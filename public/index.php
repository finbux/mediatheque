<?php
declare(strict_types=1);
ini_set('display_errors', '0');

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Router;
use Mediatheque\Core\View;
use Mediatheque\Controller\CatalogueController;
use Mediatheque\Core\Database;
use Mediatheque\Repository\PdoDocumentRepository;

try{
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD']);

$pdo = Database::connexion();
$documents = new PdoDocumentRepository($pdo);
$catalogue = new CatalogueController($documents);

$routeur = new Router();

$routeur->ajouter('GET', '/catalogue/{id}',fn(int $id)=> $catalogue->fiche($id) );
$routeur->ajouter('GET', '/catalogue', fn() => $catalogue->liste());
$routeur->ajouter('GET', '/', fn() => View::render('accueil',['titre' => 'Accueil']));


$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo $routeur->repartir($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
}
catch(Throwable $e){
    $dossierLog = __DIR__.'/../var/log';

    if(!is_dir($dossierLog)){
        mkdir($dossierLog,0775,true);
    }

    $message = sprintf(
        "[%s] %s : %s (%s:%d)\n",
        date('c'),
        $e::class,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    );
    error_log($message, 3, $dossierLog . '/app.log');

    // 2. L'utilisateur voit seulement la page propre
    http_response_code(500);
    require __DIR__ . '/../templates/erreur/500.php';

}