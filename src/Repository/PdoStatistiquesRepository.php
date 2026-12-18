<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use DateTimeImmutable;
use PDO;

/** Chiffres du résumé de la page d'accueil : tout est compté par SQL, aucun document ni membre n'est chargé. */
final class PdoStatistiquesRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array{documents: int, membres: int, retards: int} */
    public function resume(DateTimeImmutable $aujourdhui): array
    {
        // Un seul aller-retour vers la base. Même règle de retard que la page /admin/retards (RG-05) :
        // non rendu et date de retour strictement avant aujourd'hui.
        $st = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM documents) AS documents,
                (SELECT COUNT(*) FROM membres)   AS membres,
                (SELECT COUNT(*) FROM emprunts
                  WHERE rendu_le IS NULL AND retour_prevu_le < :aujourdhui) AS retards'
        );
        $st->execute([':aujourdhui' => $aujourdhui->format('Y-m-d')]);
        $ligne = $st->fetch();

        return [
            'documents' => (int) $ligne['documents'],
            'membres'   => (int) $ligne['membres'],
            'retards'   => (int) $ligne['retards'],
        ];
    }
}
