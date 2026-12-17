<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\View;
use Mediatheque\Repository\DocumentRepository;

class CatalogueController
{
    private const PAR_PAGE = 20;

    public function __construct(private DocumentRepository $documents)
    {
    }

    public function liste(): string
    {
        $tous = $this->documents->tous();
        $nbPages = max(1, (int) ceil(count($tous) / self::PAR_PAGE));

        $page = filter_var(
            $_GET['page'] ?? 1,
            FILTER_VALIDATE_INT,
            ['options' => ['default' => 1, 'min_range' => 1]]
        );
        $page = min($page, $nbPages);
        $documents = array_slice($tous, ($page - 1) * self::PAR_PAGE, self::PAR_PAGE);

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

            // Les données doivent avoir un nom : ['titre' => ...] devient la variable $titre
            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        // Résultat d'une tentative d'emprunt (voir EmpruntController) : il ne s'affiche qu'une fois
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $flash = $_SESSION['flash_emprunt'] ?? null;
        unset($_SESSION['flash_emprunt']);

        return View::render('catalogue/fiche', [
            'titre'    => $document->getTitre(),
            'document' => $document,
            'flash'    => is_array($flash) ? $flash : null,
        ]);
    }
}