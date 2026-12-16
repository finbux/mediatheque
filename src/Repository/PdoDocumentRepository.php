<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Document;

use PDO;


/**
 * Seule classe qui connaît le SQL de la table `documents`.
 * Toutes les requêtes sont préparées : aucune variable n'est jamais collée dans le SQL.
 */
class PdoDocumentRepository implements DocumentRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return Document[] */
    public function tous(): array
    {
        $st = $this->pdo->prepare('SELECT * FROM documents ORDER BY titre');
        $st->execute();

        // Chaque ligne (tableau) devient un Livre, Dvd, Magazine...
        return array_map(
            fn(array $ligne) => DocumentFactory::depuisLigne($ligne),
            $st->fetchAll()
        );
    }

    public function trouver(int $id): ?Document
    {
        $st = $this->pdo->prepare('SELECT * FROM documents WHERE id = :id');
        $st->execute([':id' => $id]);
        $ligne = $st->fetch();

        // fetch() renvoie false quand aucune ligne ne correspond
        return $ligne ? DocumentFactory::depuisLigne($ligne) : null;
    }

}