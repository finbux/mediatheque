<?php
declare(strict_types=1);

namespace Mediatheque\Service;

use DateTimeImmutable;
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Model\Document;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;
use PDO;
use PDOException;
use Throwable;

class Bibliotheque
{
    /** @var Emprunt[] */
    private array $emprunts = [];

    public function __construct(private PDO $pdo)
    {
    }

    public function emprunter(Membre $membre, Document $document, DateTimeImmutable $le): Emprunt
    {
        // 1. Contrôles, dans l'ordre du CDC (fiche 6.1) : membre (RG-02), puis document (RG-03)
        if (!$membre->peutEmprunter()) {
            throw new LimiteEmpruntsException($membre->getProfile()->limiteEmprunt());
        }

        if (!$document->estDisponible()) {
            throw new DocumentIndisponibleException();
        }

        // Les deux doivent exister en base pour qu'on puisse les relier
        if ($membre->getId() === null || $document->getId() === null) {
            throw new DonneesInvalidesException(
                'Le membre et le document doivent être enregistrés avant un emprunt.'
            );
        }

        $emprunt = new Emprunt($document, $membre, $le);

        // 2. Écritures en base : deux tables, donc en une seule transaction
        $this->pdo->beginTransaction();

        try {
            // a. UPDATE conditionnel : le test et la modification se font en une seule opération
            $st = $this->pdo->prepare(
                "UPDATE documents SET statut = 'emprunte' WHERE id = :id AND statut = 'disponible'"
            );
            $st->execute([':id' => $document->getId()]);

            // b. Aucune ligne modifiée : un autre emprunt a pris le document entre-temps (RC-23)
            if ($st->rowCount() === 0) {
                throw new DocumentIndisponibleException();
            }

            // c. Création de l'emprunt
            $st = $this->pdo->prepare(
                'INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le)
                 VALUES (:document_id, :membre_id, :emprunte_le, :retour_prevu_le)'
            );
            $st->execute([
                ':document_id'     => $document->getId(),
                ':membre_id'       => $membre->getId(),
                ':emprunte_le'     => $le->format('Y-m-d'),
                ':retour_prevu_le' => $emprunt->getDateRetourPrevue()->format('Y-m-d'),
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            // En entier ou pas du tout : au moindre échec, tout est annulé
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $this->traduire($e);
        }

        // 3. Les objets en mémoire ne sont modifiés qu'après le commit,
        //    pour qu'une erreur de base ne les laisse pas dans un état faux
        $membre->ajouterEmprunt($document);
        $this->emprunts[] = $emprunt;

        return $emprunt;
    }

    public function rendre(Emprunt $emprunt, DateTimeImmutable $le): void
    {
        // Lance EmpruntDejaRenduException si l'emprunt est déjà clôturé,
        // donc avant toute autre modification
        $emprunt->cloturer($le);

        // retire le document de la liste du membre et le repasse en "Disponible"
        $emprunt->getMembre()->retirerEmprunt($emprunt->getDocument());
    }

    /** @return Emprunt[] */
    public function empruntsEnRetard(DateTimeImmutable $au): array
    {
        return array_values(array_filter(
            $this->emprunts,
            fn(Emprunt $e) => $e->estEnCours() && $e->estEnRetard($au)
        ));
    }

    /**
     * Filet de sécurité : la table `emprunts` interdit deux emprunts en cours pour le même
     * document (clé unique uniq_emprunt_en_cours). Si cette contrainte saute, on le dit
     * comme un document indisponible, pas comme une erreur SQL.
     */
    private function traduire(Throwable $e): Throwable
    {
        if ($e instanceof PDOException
            && ($e->errorInfo[1] ?? null) === 1062
            && str_contains($e->getMessage(), 'uniq_emprunt_en_cours')) {
            return new DocumentIndisponibleException();
        }

        return $e;
    }
}   