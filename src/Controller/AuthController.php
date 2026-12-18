<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\View;
use Mediatheque\Repository\PdoUtilisateurRepository;

final class AuthController
{
    public function __construct(private PdoUtilisateurRepository $utilisateurs)
    {
    }

    /** Affiche le formulaire de connexion. */
    public function formulaire(): string
    {
        return View::render('auth/connexion', ['titre' => 'Connexion', 'erreur' => null, 'email' => '']);
    }

    /** Vérifie l'e-mail et le mot de passe envoyés par le formulaire. */
    public function connecter(): string
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        $utilisateur = $this->utilisateurs->parEmail($email);

        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur->getHash())) {
            session_regenerate_id(true);   // nouvel identifiant de session : protège contre le vol de session
            $_SESSION['utilisateur_id'] = $utilisateur->getId();
            $_SESSION['utilisateur_nom'] = $utilisateur->getNom();

            header('Location: /admin', true, 303);
            exit;
        }

        http_response_code(401);

        return View::render('auth/connexion', [
            'titre'  => 'Connexion',
            'erreur' => 'E-mail ou mot de passe incorrect.',
            'email'  => $email,
        ]);
    }

    /** Vide la session et renvoie à l'accueil. */
    public function deconnecter(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /', true, 303);
        exit;
    }
}
