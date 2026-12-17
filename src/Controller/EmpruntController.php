<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use DateTimeImmutable;
use Mediatheque\Core\View;
use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteDvdException;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Repository\DocumentRepository;
use Mediatheque\Repository\MembreRepository;
use Mediatheque\Service\Bibliotheque;

class EmpruntController
{
    public function __construct(
        private DocumentRepository $documents,
        private MembreRepository $membres,
        private Bibliotheque $bibliotheque
    ) {
    }

    /** POST /catalogue/{id}/emprunter : emprunte le document pour le membre dont on saisit la carte. */
    public function emprunter(int $id): string
    {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            http_response_code(404);

            return View::render('erreur/404', ['titre' => 'Page introuvable']);
        }

        $saisie = $_POST['carte'] ?? '';
        $carte = is_string($saisie) ? strtoupper(trim($saisie)) : '';
        $membre = null;

        try {
            if ($carte === '') {
                throw new DonneesInvalidesException('Saisissez le numéro de carte du membre.');
            }

            // Le membre est relu depuis la base, avec ses emprunts en cours (nécessaires à la limite RG-02)
            $membre = $this->membres->trouverParCarte($carte);
            if ($membre === null) {
                throw new DonneesInvalidesException('Aucun membre ne porte ce numéro de carte.');
            }

            $emprunt = $this->bibliotheque->emprunter($membre, $document, new DateTimeImmutable('today'));
        } catch (LimiteEmpruntsException) {
            return $this->terminer($id, 'erreur', sprintf(
                '%s a atteint sa limite de %d emprunts en cours.',
                $membre->getNom(),
                $membre->getProfile()->limiteEmprunt()
            ), $carte);
        } catch (LimiteDvdException) {
            // À placer avant DonneesInvalidesException : c'est une classe fille
            return $this->terminer($id, 'erreur', sprintf(
                '%s a atteint son quota de DVD : %d à la fois avec le profil %s.',
                $membre->getNom(),
                $membre->getProfile()->limiteDvd(),
                $membre->getProfile()->libelle()
            ), $carte);
        } catch (DocumentIndisponibleException) {
            return $this->terminer($id, 'erreur', 'Ce document n\'est plus disponible : il vient d\'être emprunté.', $carte);
        } catch (DonneesInvalidesException $e) {
            return $this->terminer($id, 'erreur', $e->getMessage(), $carte);
        }

        return $this->terminer($id, 'succes', sprintf(
            '%s a emprunté ce document. Retour prévu le %s.',
            $membre->getNom(),
            $emprunt->getDateRetourPrevue()->format('d/m/Y')
        ));
    }

    /** Retient le résultat pour la fiche, puis redirige (Post/Redirect/Get). */
    private function terminer(int $idDocument, string $type, string $message, string $carte = ''): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash_emprunt'] = ['type' => $type, 'message' => $message, 'carte' => $carte];

        header('Location: /catalogue/' . $idDocument, true, 303);

        return '';
    }
}