<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Membre;
use Mediatheque\Model\Profile;
use PDO;
use PDOException;
use Throwable;


class PdoMembreRepository implements MembreRepository
{
    // Format du numéro de carte : MQV-2026-00042
    private const PREFIXE_CARTE = 'MQV';

    public function __construct(private PDO $pdo)
    {
    }

    /** @return Membre[] */
    public function tous(): array
    {
        $st = $this->pdo->prepare('SELECT * FROM membres ORDER BY nom');
        $st->execute();

        return array_map(
            fn(array $ligne) => $this->hydrater($ligne),
            $st->fetchAll()
        );
    }

    public function trouver(int $id): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        // fetch() renvoie false quand aucune ligne ne correspond
        return $ligne ? $this->avecEmprunts($this->hydrater($ligne)) : null;
    }

    public function trouverParCarte(string $numero): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE numero_carte = :numero');
        $st->execute([':numero' => $numero]);
        $ligne = $st->fetch();

        return $ligne ? $this->avecEmprunts($this->hydrater($ligne)) : null;
    }

    /**
     * INSERT si le membre n'a pas encore d'id, UPDATE sinon.
     */
    public function enregistrer(Membre $m): void
    {
        if ($m->getId() === null) {
            $this->inserer($m);
        } else {
            $this->mettreAJour($m);
        }
    }

    private function inserer(Membre $m): void
    {
        // Le calcul du numéro de carte et l'INSERT forment un seul bloc :
        // si l'un échoue, rien n'est écrit en base.
        $this->pdo->beginTransaction();

        try {
            $numeroCarte = $this->prochaineCarte(date('Y'));

            $st = $this->pdo->prepare(
                'INSERT INTO membres (numero_carte, nom, email, profil)
                 VALUES (:numero_carte, :nom, :email, :profil)'
            );
            $st->execute([
                ':numero_carte' => $numeroCarte,
                ':nom'          => $m->getNom(),
                ':email'        => $m->getEmail(),
                ':profil'       => $m->getProfile()->value,
            ]);

            $id = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $this->traduire($e);
        }

        // L'objet reçoit l'id et le numéro de carte attribués par la base
        $m->restaurer($id, $numeroCarte);
    }

    private function mettreAJour(Membre $m): void
    {
        // Le numéro de carte ne change jamais après la création
        $st = $this->pdo->prepare(
            'UPDATE membres SET nom = :nom, email = :email, profil = :profil WHERE id = :id'
        );
        try {
            $st->execute([
                ':nom'   => $m->getNom(),
                ':email' => $m->getEmail(),
                ':profil' => $m->getProfile()->value,
                ':id'    => $m->getId(),
            ]);
        } catch (PDOException $e) {
            throw $this->traduire($e);
        }
    }

    /**
     * RG-19 : l'email est unique. Une violation de cette contrainte devient un message clair,
     * jamais une erreur SQL affichée. Toute autre erreur est renvoyée telle quelle.
     */
    private function traduire(Throwable $e): Throwable
    {
        // 1062 = code MySQL « Duplicate entry » ; on vérifie que la clé en cause est bien `email`
        if ($e instanceof PDOException
            && ($e->errorInfo[1] ?? null) === 1062
            && str_contains($e->getMessage(), 'email')) {
            return new DonneesInvalidesException('Cette adresse est déjà utilisée.');
        }

        return $e;
    }

    /**
     * Prochain numéro de carte pour une année : MQV-2026-00043 si le dernier est MQV-2026-00042.
     */
    private function prochaineCarte(string $annee): string
    {
        $st = $this->pdo->prepare(
            "SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX(numero_carte, '-', -1) AS UNSIGNED)), 0)
             FROM membres
             WHERE numero_carte LIKE :motif
             FOR UPDATE"
        );
        $st->execute([':motif' => self::PREFIXE_CARTE . '-' . $annee . '-%']);

        return sprintf('%s-%s-%05d', self::PREFIXE_CARTE, $annee, (int) $st->fetchColumn() + 1);
    }

    /**
     * Charge les documents actuellement empruntés par le membre (emprunts non rendus).
     */
    private function avecEmprunts(Membre $membre): Membre
    {
        $st = $this->pdo->prepare(
            'SELECT d.*
             FROM emprunts e
             JOIN documents d ON d.id = e.document_id
             WHERE e.membre_id = :membre_id AND e.rendu_le IS NULL
             ORDER BY e.emprunte_le'
        );
        $st->execute([':membre_id' => $membre->getId()]);

        $membre->restaurerEmprunts(array_map(
            fn(array $ligne) => DocumentFactory::depuisLigne($ligne),
            $st->fetchAll()
        ));

        return $membre;
    }

    /** Transforme une ligne de la table en objet Membre. */
    private function hydrater(array $ligne): Membre
    {
        $membre = new Membre($ligne['nom'], $ligne['email'], Profile::from($ligne['profil']));

        // On remet l'identité telle qu'elle est en base
        $membre->restaurer((int) $ligne['id'], $ligne['numero_carte']);

        return $membre;
    }
}