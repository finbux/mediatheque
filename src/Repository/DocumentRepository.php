<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Document;

interface DocumentRepository
{
    /** @return Document[] */
    public function tous(): array;

    public function trouver(int $id): ?Document;

    /** Ajoute le document s'il est nouveau, le met à jour sinon. */
    public function enregistrer(Document $d): void;

    /** @throws \Mediatheque\Exception\DonneesInvalidesException si le document est emprunté ou a un historique */
    public function supprimer(int $id): void;
}