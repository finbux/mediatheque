<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Membre;

/**
 * Contrat de lecture et d'écriture des membres.
 * Le reste du code ne dépend que de cette interface, jamais du SQL.
 */
interface MembreRepository
{
    /** @return Membre[] */
    public function tous(): array;

    public function trouver(int $id): ?Membre;

    public function trouverParCarte(string $numero): ?Membre;

    public function enregistrer(Membre $m): void;
}