<?php
namespace Mediatheque\Repository;

use Mediatheque\Model\Document;

interface DocumentRepository
{
    public function tous(): array;
    public function trouver(int $id): ?Document;
}