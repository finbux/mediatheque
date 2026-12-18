<?php
declare(strict_types=1);

/**
 * Crée (ou réinitialise) un compte du personnel, depuis le terminal :
 *     php creer-admin.php
 * Le mot de passe est saisi à l'écran sans s'afficher : il n'apparaît ni dans le code, ni dans git, ni dans l'historique du terminal.
 */

use Mediatheque\Core\Database;
use Mediatheque\Repository\PdoUtilisateurRepository;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD']);

function lire(string $question, bool $masque = false): string
{
    echo $question;
    if ($masque) {
        system('stty -echo');
    }
    $ligne = fgets(STDIN);
    if ($masque) {
        system('stty echo');
        echo "\n";
    }

    return $ligne === false ? '' : rtrim($ligne, "\r\n");
}

// Même connexion que le site (lit DB_HOST, DB_PORT, DB_NAME… dans .env)
$pdo = Database::connexion();

$nom = lire('Nom affiché : ');
$email = lire('Adresse e-mail : ');
$mdp = lire('Mot de passe (12 caractères minimum) : ', true);
$confirmation = lire('Confirmer le mot de passe : ', true);

if ($nom === '' || mb_strlen($nom) > 100) {
    fwrite(STDERR, "Nom invalide.\n");
    exit(1);
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 255) {
    fwrite(STDERR, "Adresse e-mail invalide.\n");
    exit(1);
}
if (mb_strlen($mdp) < 12) {
    fwrite(STDERR, "Mot de passe trop court (12 caractères minimum).\n");
    exit(1);
}
if (!hash_equals($mdp, $confirmation)) {
    fwrite(STDERR, "Les deux mots de passe sont différents.\n");
    exit(1);
}

$cree = (new PdoUtilisateurRepository($pdo))->creerOuMettreAJour($nom, $email, password_hash($mdp, PASSWORD_DEFAULT));

echo $cree ? "Compte créé.\n" : "Ce compte existait : nom et mot de passe mis à jour.\n";
