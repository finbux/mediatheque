<?php
declare(strict_types=1);
ini_set('display_errors', '0');

require __DIR__ . '/../vendor/autoload.php';

use Mediatheque\Core\Router;
use Mediatheque\Core\View;
use Mediatheque\Controller\CatalogueController;
use Mediatheque\Controller\DocumentController;
use Mediatheque\Controller\MembreController;
use Mediatheque\Controller\AdminEmpruntController;
use Mediatheque\Core\Database;
use Mediatheque\Repository\PdoDocumentRepository;
use Mediatheque\Repository\PdoMembreRepository;
use Mediatheque\Repository\PdoEmpruntRepository;
use Mediatheque\Controller\EmpruntController;
use Mediatheque\Service\Bibliotheque;



try{
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD']);

$pdo = Database::connexion();
$documents = new PdoDocumentRepository($pdo);
$catalogue = new CatalogueController($documents);
$membres = new PdoMembreRepository($pdo);
$emprunts = new PdoEmpruntRepository($pdo);                       // doit être créé AVANT le contrôleur
$membreController = new MembreController($membres, $emprunts);    // les deux arguments
$documentController = new DocumentController($documents);
$bibliotheque = new Bibliotheque($pdo);
$empruntController = new EmpruntController($documents, $membres, $bibliotheque);
$emprunts = new PdoEmpruntRepository($pdo);
$adminEmpruntController = new AdminEmpruntController($emprunts, $bibliotheque);


$routeur = new Router();

$routeur->ajouter('GET', '/catalogue/{id}',fn(int $id)=> $catalogue->fiche($id) );
$routeur->ajouter('GET', '/catalogue', fn() => $catalogue->liste());
$routeur->ajouter('GET', '/', fn() => View::render('accueil',['titre' => 'Accueil']));
$routeur->ajouter('GET', '/admin', fn() => View::render('admin/accueil',['titre' => 'Administration']));
$routeur->ajouter('POST', '/admin/membres/nouveau', fn() => $membreController->creer());
$routeur->ajouter('GET',  '/admin/membres/nouveau', fn() => $membreController->nouveau());
$routeur->ajouter('GET',  '/admin/membres/{id}',    fn(int $id) => $membreController->fiche($id));
$routeur->ajouter('GET',  '/admin/membres',          fn() => $membreController->liste());
$routeur->ajouter('GET',  '/admin/documents',         fn() => $documentController->liste());
$routeur->ajouter('GET',  '/admin/documents/nouveau', fn() => $documentController->nouveau());
$routeur->ajouter('POST', '/admin/documents/nouveau', fn() => $documentController->creer());
$routeur->ajouter('GET',  '/admin/documents/{id}/modifier',  fn(int $id) => $documentController->modifier($id));
$routeur->ajouter('POST', '/admin/documents/{id}/modifier',  fn(int $id) => $documentController->mettreAJour($id));
$routeur->ajouter('GET',  '/admin/documents/{id}/supprimer', fn(int $id) => $documentController->confirmerSuppression($id));
$routeur->ajouter('POST', '/admin/documents/{id}/supprimer', fn(int $id) => $documentController->supprimer($id));
$routeur->ajouter('POST', '/catalogue/{id}/emprunter', fn(int $id) => $empruntController->emprunter($id));
$routeur->ajouter('GET',  '/admin/emprunts',              fn() => $adminEmpruntController->liste());
$routeur->ajouter('POST', '/admin/emprunts/{id}/rendre',  fn(int $id) => $adminEmpruntController->rendre($id));
$routeur->ajouter('GET', '/admin/retards', fn() => $adminEmpruntController->retards());
$routeur->ajouter('POST', '/admin/membres/{id}/profil', fn(int $id) => $membreController->changerProfil($id));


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