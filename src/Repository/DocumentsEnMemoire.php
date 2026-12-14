<?php
namespace Mediatheque\Repository;

use Mediatheque\Model\Livre;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\LivreNumerique;
use Mediatheque\Model\Magazine;
use Mediatheque\Model\Document;


class DocumentsEnMemoire implements DocumentRepository
{
    private array $documents = [];

    public function __construct()
    {
        // À remplir avec les 25 documents (minimum) de l'annexe A
       $liste = [
            new Livre('Dune', 'Frank Herbert', '978-2266320481'),
            new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125),
            new Magazine('Revue Horizons', 12),
            new LivreNumerique('Dune (numérique)', 'Frank Herbert', '978-2266320481'),
        ];  

            foreach ($liste as $position => $document) {
            $id = $position + 1;
            $document->setId($id);
            $this->documents[$id] = $document;
        }

    }

   
    public function tous(): array
    {
        return array_values($this->documents);   // ← pas $documents tout seul

    }

    public function trouver(int $id): ?Document
    {
        return $this->documents[$id] ?? null;
    }
}