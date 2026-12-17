<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use DateTimeImmutable;
use Mediatheque\Core\View;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Model\Membre;
use Mediatheque\Model\Profile;
use Mediatheque\Repository\EmpruntRepository;
use Mediatheque\Repository\MembreRepository;

class MembreController
{
    private const NOM_MAX = 100;     // taille de la colonne membres.nom
    private const EMAIL_MAX = 255;   // taille de la colonne membres.email

    public function __construct(
        private MembreRepository $membres,
        private EmpruntRepository $emprunts
    ) {
    }

    /** GET /admin/membres : liste de tous les membres. */
    public function liste(): string
    {
        $this->demarrerSession();

        // Message de confirmation laissé par creer() : il ne s'affiche qu'une seule fois
        $idInscrit = $_SESSION['membre_inscrit'] ?? null;
        unset($_SESSION['membre_inscrit']);
        
        return View::render('admin/membres/liste', [
            'titre'   => 'Membres',
            'membres' => $this->membres->tous(),
            'inscrit' => is_int($idInscrit) ? $this->membres->trouver($idInscrit) : null,
        ]);
    }

    /** GET /admin/membres/nouveau : affiche le formulaire vide. */
    public function nouveau(): string
    {
        return $this->formulaire();
    }

    /** POST /admin/membres/nouveau : valide, enregistre, puis redirige vers la liste des membres. */
    public function creer(): string
    {
        // Le numéro de carte n'est jamais dans le formulaire : il est généré en base (RG-10).
        $nom = $this->champ('nom');
        $email = $this->champ('email');
        $saisieProfil = $this->champ('profil');

        try {
            if (mb_strlen($nom) > self::NOM_MAX) {
                throw new DonneesInvalidesException('Le nom ne doit pas dépasser ' . self::NOM_MAX . ' caractères.');
            }
            if (mb_strlen($email) > self::EMAIL_MAX) {
                throw new DonneesInvalidesException('L\'adresse e-mail ne doit pas dépasser ' . self::EMAIL_MAX . ' caractères.');
            }

            // tryFrom() renvoie null si la valeur n'est pas un profil connu (formulaire modifié à la main, par exemple)
            $profil = Profile::tryFrom($saisieProfil);
            if ($profil === null) {
                throw new DonneesInvalidesException('Choisissez un profil d\'abonnement.');
            }

            // Le constructeur applique les règles du modèle (nom non vide, e-mail valide)
            $membre = new Membre($nom, $email, $profil);

            // Le repository génère le numéro de carte et traduit le doublon d'e-mail (RG-19)
            $this->membres->enregistrer($membre);
        } catch (DonneesInvalidesException $e) {
            // On réaffiche le formulaire avec le message et les valeurs déjà saisies
            http_response_code(422);

            return $this->formulaire($e->getMessage(), $nom, $email, $saisieProfil);
        }

        // On retient quel membre vient d'être ajouté, pour le confirmer sur la liste
        $this->demarrerSession();
        $_SESSION['membre_inscrit'] = $membre->getId();

        // Redirection après un POST : recharger la page ne crée pas un second membre
        header('Location: /admin/membres', true, 303);

        return '';
    }

    /** GET /admin/membres/{id} : fiche du membre. */
    public function fiche(int $id): string
    {
        $membre = $this->membres->trouver($id);

        if ($membre === null) {
            http_response_code(404);

            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        $this->demarrerSession();
        $flash = $_SESSION['flash_membre'] ?? null;
        unset($_SESSION['flash_membre']);

        return View::render('admin/membres/fiche', [
            'titre'      => $membre->getNom(),
            'membre'     => $membre,
            'profils'    => Profile::cases(),
            'flash'      => is_array($flash) ? $flash : null,
            'emprunts'   => $this->emprunts->parMembre($membre),
            'aujourdhui' => new DateTimeImmutable('today'),
        ]);
    }

    /** POST /admin/membres/{id}/profil : change le profil d'abonnement du membre. */
    public function changerProfil(int $id): string
    {
        $membre = $this->membres->trouver($id);

        if ($membre === null) {
            http_response_code(404);

            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        $profil = Profile::tryFrom($this->champ('profil'));

        if ($profil === null) {
            return $this->terminerProfil($id, 'erreur', 'Choisissez un profil d\'abonnement.');
        }

        $ancien = $membre->getProfile();
        $membre->changerProfil($profil);
        $this->membres->enregistrer($membre);

        $message = sprintf('Le profil de %s est maintenant « %s ».', $membre->getNom(), $profil->libelle());

        // Les emprunts en cours ne sont jamais retirés : on prévient seulement si le nouveau quota est dépassé
        if ($membre->nombreEmprunts() > $profil->limiteEmprunt()) {
            $message .= sprintf(
                ' Il a %d emprunts en cours pour %d autorisés : il pourra emprunter de nouveau quand il sera repassé sous ce quota.',
                $membre->nombreEmprunts(),
                $profil->limiteEmprunt()
            );
        } elseif ($membre->nombreDvd() > $profil->limiteDvd()) {
            $message .= sprintf(
                ' Il a %d DVD en cours pour %d autorisé%s : il pourra emprunter un DVD quand il en aura rendu.',
                $membre->nombreDvd(),
                $profil->limiteDvd(),
                $profil->limiteDvd() > 1 ? 's' : ''
            );
        }

        return $this->terminerProfil($id, $ancien === $profil ? 'erreur' : 'succes',
            $ancien === $profil ? 'Ce membre a déjà le profil « ' . $profil->libelle() . ' ».' : $message);
    }

    /** Retient le résultat pour la fiche, puis redirige (Post/Redirect/Get). */
    private function terminerProfil(int $id, string $type, string $message): string
    {
        $this->demarrerSession();
        $_SESSION['flash_membre'] = ['type' => $type, 'message' => $message];

        header('Location: /admin/membres/' . $id, true, 303);

        return '';
    }

    private function formulaire(?string $erreur = null, string $nom = '', string $email = '', string $profil = 'standard'): string
    {
        return View::render('admin/membres/nouveau', [
            'titre'   => 'Ajouter un membre',
            'erreur'  => $erreur,
            'nom'     => $nom,
            'email'   => $email,
            'profil'  => $profil,
            'profils' => Profile::cases(),
        ]);
    }

    /** Lit un champ du formulaire : toujours du texte, sans espaces autour. */
    private function champ(string $nom): string
    {
        $valeur = $_POST[$nom] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }

    private function demarrerSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}