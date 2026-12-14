<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD']);

use Mediatheque\Core\Router;
use Mediatheque\Controller\CatalogueController;
use Mediatheque\Repository\DocumentsEnMemoire;

$routeur = new Router();
$catalogue = new CatalogueController(new DocumentsEnMemoire());

$routeur->ajouter('GET', '/catalogue/{id}', fn(int $id) => $catalogue->fiche($id));
$routeur->ajouter('GET', '/catalogue', fn() => $catalogue->liste());

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);