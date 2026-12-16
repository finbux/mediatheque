<?php

namespace Mediatheque\Controller;

use Mediatheque\Repository\DocumentRepository;
use Mediatheque\Core\View;

class CatalogueController{

    private const PAR_PAGE = 20;

    public function __construct(private DocumentRepository $documents)
    {
    }

    public function liste() :string{
        
        $tous = $this->documents->tous();
        $nbPages = max(1, (int) ceil(count($tous) / self::PAR_PAGE));


        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
        $page = min($page,$nbPages);
        $documents = array_slice($tous,($page - 1)* self::PAR_PAGE, self::PAR_PAGE);

        return View::render('catalogue/liste', [
            'titre'     => 'Catalogue',
            'documents' => $documents,
            'page'      => $page,
            'nbPages'   => $nbPages,
        ]);
    }

    public function fiche(int $id): string
    {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            http_response_code(404);

            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        return View::render('catalogue/fiche', [
            'titre'    => $document->getTitre(),
            'document' => $document,
        ]);
    }
}