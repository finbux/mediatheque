<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Emprunt;
use Mediatheque\Model\Membre;
use PDO;

/**
 * Lecture des emprunts. Les écritures (emprunter, rendre) restent dans Bibliotheque,
 * qui les fait en transaction. Toutes les requêtes sont préparées.
 */
class PdoEmpruntRepository implements EmpruntRepository
{
    // Colonnes du document (d.*, lues par DocumentFactory) et de l'emprunt (préfixe e_)
    private const COLONNES_EMPRUNT =
        'd.*, e.id AS e_id, e.emprunte_le AS e_emprunte_le,
         e.retour_prevu_le AS e_retour_prevu_le, e.rendu_le AS e_rendu_le';

    public function __construct(private PDO $pdo)
    {
    }

    /** @return Emprunt[] */
    public function enCours(): array
    {
        return $this->avecMembres('e.rendu_le IS NULL', [], 'e.retour_prevu_le, e.id');
    }

    /** @return Emprunt[] */
    public function enRetard(DateTimeImmutable $aujourdhui): array
    {
        // Strictement avant aujourd'hui : un document dû aujourd'hui n'est pas encore en retard.
        // Le filtre et le tri sont faits par SQL ; le nombre de jours est calculé par Emprunt::joursDeRetard().
        return $this->avecMembres(
            'e.rendu_le IS NULL AND e.retour_prevu_le < :aujourdhui',
            [':aujourdhui' => $aujourdhui->format('Y-m-d')],
            'e.retour_prevu_le ASC, e.id'
        );
    }

    public function trouverEnCours(int $id): ?Emprunt
    {
        $st = $this->pdo->prepare(
            'SELECT ' . self::COLONNES_EMPRUNT . ',
                    m.id AS m_id, m.numero_carte AS m_carte, m.nom AS m_nom, m.email AS m_email
             FROM emprunts e
             JOIN documents d ON d.id = e.document_id
             JOIN membres m ON m.id = e.membre_id
             WHERE e.id = :id AND e.rendu_le IS NULL'
        );
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        return $ligne ? $this->hydrater($ligne, $this->membreDepuisLigne($ligne)) : null;
    }

    /** @return Emprunt[] */
    public function parMembre(Membre $membre): array
    {
        $st = $this->pdo->prepare(
            'SELECT ' . self::COLONNES_EMPRUNT . '
             FROM emprunts e
             JOIN documents d ON d.id = e.document_id
             WHERE e.membre_id = :membre_id
             ORDER BY (e.rendu_le IS NULL) DESC, e.emprunte_le DESC, e.id DESC'
        );
        $st->execute([':membre_id' => $membre->getId()]);

        // Le membre est déjà connu : tous ses emprunts partagent le même objet
        return array_map(
            fn(array $ligne) => $this->hydrater($ligne, $membre),
            $st->fetchAll()
        );
    }

    /**
     * Emprunts (avec document et membre) selon une condition.
     * $condition et $ordre sont écrits dans ce fichier, jamais fournis par l'utilisateur :
     * les valeurs variables passent uniquement par les paramètres nommés.
     *
     * @param array<string, string> $parametres
     * @return Emprunt[]
     */
    private function avecMembres(string $condition, array $parametres, string $ordre): array
    {
        $st = $this->pdo->prepare(
            'SELECT ' . self::COLONNES_EMPRUNT . ',
                    m.id AS m_id, m.numero_carte AS m_carte, m.nom AS m_nom, m.email AS m_email
             FROM emprunts e
             JOIN documents d ON d.id = e.document_id
             JOIN membres m ON m.id = e.membre_id
             WHERE ' . $condition . '
             ORDER BY ' . $ordre
        );
        $st->execute($parametres);

        return array_map(
            fn(array $ligne) => $this->hydrater($ligne, $this->membreDepuisLigne($ligne)),
            $st->fetchAll()
        );
    }

    /** Transforme une ligne en objet Emprunt, avec son Document et son Membre. */
    private function hydrater(array $ligne, Membre $membre): Emprunt
    {
        $document = DocumentFactory::depuisLigne($ligne);

        $emprunt = new Emprunt($document, $membre, new DateTimeImmutable($ligne['e_emprunte_le']));

        // On remet l'état tel qu'il est en base : id, retour prévu enregistré, date de retour
        $emprunt->restaurer(
            (int) $ligne['e_id'],
            new DateTimeImmutable($ligne['e_retour_prevu_le']),
            $ligne['e_rendu_le'] !== null ? new DateTimeImmutable($ligne['e_rendu_le']) : null
        );

        return $emprunt;
    }

    private function membreDepuisLigne(array $ligne): Membre
    {
        $membre = new Membre($ligne['m_nom'], $ligne['m_email']);
        $membre->restaurer((int) $ligne['m_id'], $ligne['m_carte']);

        return $membre;
    }
}