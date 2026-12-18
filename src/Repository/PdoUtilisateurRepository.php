<?php
declare(strict_types=1);

namespace Mediatheque\Repository;

use Mediatheque\Model\Utilisateur;
use PDO;

final class PdoUtilisateurRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** Cherche un compte par son e-mail. Renvoie null s'il n'existe pas. */
    public function parEmail(string $email): ?Utilisateur
    {
        $st = $this->pdo->prepare('SELECT id, nom, mot_de_passe FROM utilisateurs WHERE email = :email');
        $st->execute([':email' => strtolower(trim($email))]);
        $ligne = $st->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Utilisateur((int) $ligne['id'], $ligne['nom'], $ligne['mot_de_passe']);
    }

    /** Crée le compte, ou met à jour son nom et son mot de passe si l'e-mail existe déjà (utilisé par creer-admin.php). */
    public function creerOuMettreAJour(string $nom, string $email, string $hash): bool
    {
        $existe = $this->parEmail($email) !== null;

        $st = $this->pdo->prepare(
            'INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :hash)
             ON DUPLICATE KEY UPDATE nom = VALUES(nom), mot_de_passe = VALUES(mot_de_passe)'
        );
        $st->execute([':nom' => $nom, ':email' => strtolower(trim($email)), ':hash' => $hash]);

        return !$existe;
    }
}
