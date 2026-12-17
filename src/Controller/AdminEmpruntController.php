<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use DateTimeImmutable;
use Mediatheque\Core\View;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Model\Emprunt;
use Mediatheque\Repository\EmpruntRepository;
use Mediatheque\Service\Bibliotheque;

/** Gestion des emprunts côté administration : emprunts en cours, retards, retour d'un document. */
class AdminEmpruntController
{
    public function __construct(
        private EmpruntRepository $emprunts,
        private Bibliotheque $bibliotheque
    ) {
    }

    /** GET /admin/emprunts */
    public function liste(): string
    {
        $aujourdhui = new DateTimeImmutable('today');

        return View::render('admin/emprunts/liste', [
            'titre'      => 'Emprunts',
            'emprunts'   => $this->emprunts->enCours(),
            'nbEnRetard' => count($this->emprunts->enRetard($aujourdhui)),
            'aujourdhui' => $aujourdhui,
            'flash'      => $this->lireFlash(),
        ]);
    }

    /** GET /admin/retards : emprunts dont le retour prévu est dépassé, du plus ancien au plus récent */
    public function retards(): string
    {
        $aujourdhui = new DateTimeImmutable('today');
        $emprunts = $this->emprunts->enRetard($aujourdhui);

        return View::render('admin/emprunts/retards', [
            'titre'      => 'Retards',
            'emprunts'   => $emprunts,
            'nbEnCours'  => count($this->emprunts->enCours()),
            'aujourdhui' => $aujourdhui,
            'flash'      => $this->lireFlash(),
        ]);
    }

    /** POST /admin/emprunts/{id}/rendre */
    public function rendre(int $id): string
    {
        $emprunt = $this->emprunts->trouverEnCours($id);
        $aujourdhui = new DateTimeImmutable('today');

        // Le formulaire dit d'où il vient. Seules deux pages sont possibles : jamais d'adresse libre.
        $retour = ($_POST['retour'] ?? '') === 'retards' ? '/admin/retards' : '/admin/emprunts';

        if ($emprunt === null) {
            return $this->terminer('erreur', 'Cet emprunt n\'existe pas ou a déjà été rendu.', $retour);
        }

        try {
            $this->bibliotheque->rendreParId($id, $aujourdhui);
        } catch (DonneesInvalidesException $e) {
            // Rendu par quelqu'un d'autre entre l'affichage de la liste et ce clic
            return $this->terminer('erreur', $e->getMessage(), $retour);
        }

        $retard = $emprunt->joursDeRetard($aujourdhui);

        return $this->terminer('succes', sprintf(
            '« %s » a été rendu par %s%s.',
            $emprunt->getDocument()->getTitre(),
            $emprunt->getMembre()->getNom(),
            $retard > 0 ? sprintf(' avec %d jour%s de retard', $retard, $retard > 1 ? 's' : '') : ''
        ), $retour);
    }

    /** Lit le message flash une seule fois (il disparaît après lecture). */
    private function lireFlash(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $flash = $_SESSION['flash_emprunt_admin'] ?? null;
        unset($_SESSION['flash_emprunt_admin']);

        return is_array($flash) ? $flash : null;
    }

    /** Retient le résultat pour la liste, puis redirige (Post/Redirect/Get). */
    private function terminer(string $type, string $message, string $retour): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_emprunt_admin'] = ['type' => $type, 'message' => $message];

        header('Location: ' . $retour, true, 303);

        return '';
    }
}