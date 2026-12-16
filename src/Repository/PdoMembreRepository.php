<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use LogicException;
use Mediatheque\Model\Membre;
use PDO;


class PdoMembreRepository implements MembreRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function trouver(int $id): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        // fetch() renvoie false quand aucune ligne ne correspond
        return $ligne ? $this->hydrater($ligne) : null;
    }

    public function trouverParCarte(string $numero): ?Membre
    {
        $st = $this->pdo->prepare('SELECT * FROM membres WHERE numero_carte = :numero');
        $st->execute([':numero' => $numero]);
        $ligne = $st->fetch();

        return $ligne ? $this->hydrater($ligne) : null;
    }

    public function enregistrer(Membre $m): void
    {
        // Le contrat de l'interface impose cette méthode : on la déclare,
        // mais elle sera écrite à une prochaine étape.
        throw new LogicException('enregistrer() n\'est pas encore écrite.');
    }

    /** Transforme une ligne de la table en objet Membre. */
    private function hydrater(array $ligne): Membre
    {
        // Le constructeur applique les mêmes contrôles que pour un nouveau membre
        $membre = new Membre($ligne['nom'], $ligne['email']);

        // On remet l'identité telle qu'elle est en base
        $membre->restaurer((int) $ligne['id'], $ligne['numero_carte']);

        return $membre;
    }
}