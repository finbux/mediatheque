<?php
declare(strict_types=1);

namespace Mediatheque\Controller;

use Mediatheque\Core\View;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Factory\DocumentFactory;
use Mediatheque\Model\Document;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\Livre;
use Mediatheque\Model\LivreNumerique;
use Mediatheque\Model\Magazine;
use Mediatheque\Model\Statut;
use Mediatheque\Repository\DocumentRepository;

/** Gestion des documents côté administration : liste, ajout, modification, suppression. */
class DocumentController
{
    private const TEXTE_MAX = 255;   // à aligner sur la taille des colonnes titre et createur

    public function __construct(private DocumentRepository $documents)
    {
    }

    /** GET /admin/documents */
    public function liste(): string
    {
        $this->demarrerSession();

        // Message laissé par une action (ajout, modification, suppression) : il ne s'affiche qu'une fois
        $flash = $_SESSION['flash_document'] ?? null;
        unset($_SESSION['flash_document']);

        return View::render('admin/documents/liste', [
            'titre'     => 'Documents',
            'documents' => $this->documents->tous(),
            'flash'     => is_array($flash) ? $flash : null,
        ]);
    }

    // ---------- Ajout ----------

    /** GET /admin/documents/nouveau */
    public function nouveau(): string
    {
        return $this->formulaire();
    }

    /** POST /admin/documents/nouveau */
    public function creer(): string
    {
        $valeurs = $this->lireFormulaire();

        try {
            $this->verifierLongueurs($valeurs);

            // Les constructeurs du modèle refusent les données absurdes
            $document = DocumentFactory::depuisFormulaire($valeurs);

            // Le repository attribue la référence en base
            $this->documents->enregistrer($document);
        } catch (DonneesInvalidesException $e) {
            http_response_code(422);

            return $this->formulaire($e->getMessage(), $valeurs);
        }

        return $this->terminer('ajoute', $document->getTitre(), $document->getReference(), $document->getId());
    }

    // ---------- Modification ----------

    /** GET /admin/documents/{id}/modifier */
    public function modifier(int $id): string
    {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            return $this->introuvable();
        }

        return $this->formulaire(null, $this->valeursDe($document), $id);
    }

    /** POST /admin/documents/{id}/modifier */
    public function mettreAJour(int $id): string
    {
        $existant = $this->documents->trouver($id);

        if ($existant === null) {
            return $this->introuvable();
        }

        $valeurs = $this->lireFormulaire();
        $valeurs['type'] = DocumentFactory::cle($existant);   // le type d'un document ne change jamais

        try {
            $this->verifierLongueurs($valeurs);

            // Nouvel objet validé par les constructeurs, qui reprend l'identité du document existant
            $document = DocumentFactory::depuisFormulaire($valeurs);
            $document->restaurer(
                $id,
                $existant->getReference(),
                Statut::from($existant->estDisponible() ? 'disponible' : 'emprunte')
            );

            $this->documents->enregistrer($document);
        } catch (DonneesInvalidesException $e) {
            http_response_code(422);

            return $this->formulaire($e->getMessage(), $valeurs, $id);
        }

        return $this->terminer('modifie', $document->getTitre(), $document->getReference(), $id);
    }

    // ---------- Suppression ----------

    /** GET /admin/documents/{id}/supprimer : page de confirmation. */
    public function confirmerSuppression(int $id): string
    {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            return $this->introuvable();
        }

        return $this->pageSuppression($document);
    }

    /** POST /admin/documents/{id}/supprimer */
    public function supprimer(int $id): string
    {
        $document = $this->documents->trouver($id);

        if ($document === null) {
            return $this->introuvable();
        }

        try {
            $this->documents->supprimer($id);
        } catch (DonneesInvalidesException $e) {
            // Document emprunté ou présent dans l'historique : on reste sur la confirmation avec le motif
            http_response_code(409);

            return $this->pageSuppression($document, $e->getMessage());
        }

        return $this->terminer('supprime', $document->getTitre(), $document->getReference(), null);
    }

    // ---------- Outils ----------

    private function pageSuppression(Document $document, ?string $erreur = null): string
    {
        return View::render('admin/documents/supprimer', [
            'titre'    => 'Supprimer un document',
            'document' => $document,
            'erreur'   => $erreur,
        ]);
    }

    /** $idModif : id du document en cours de modification, null pour un ajout. */
    private function formulaire(?string $erreur = null, array $valeurs = [], ?int $idModif = null): string
    {
        return View::render('admin/documents/formulaire', [
            'titre'   => $idModif === null ? 'Ajouter un document' : 'Modifier un document',
            'erreur'  => $erreur,
            'idModif' => $idModif,
            'valeurs' => $valeurs + [
                'type' => '', 'titre' => '', 'createur' => '', 'isbn' => '', 'duree_minutes' => '', 'numero' => '',
            ],
        ]);
    }

    /** Valeurs d'un document existant, pour préremplir le formulaire de modification. */
    private function valeursDe(Document $d): array
    {
        return [
            'type'          => DocumentFactory::cle($d),
            'titre'         => $d->getTitre(),
            'createur'      => $d instanceof Magazine ? '' : $d->createur(),
            'isbn'          => $d instanceof Livre || $d instanceof LivreNumerique ? (string) $d->getIsbn() : '',
            'duree_minutes' => $d instanceof Dvd ? (string) $d->getDureeMinutes() : '',
            'numero'        => $d instanceof Magazine ? (string) $d->getNumero() : '',
        ];
    }

    /** Lit les champs du formulaire : toujours du texte, sans espaces autour. */
    private function lireFormulaire(): array
    {
        $valeurs = [];

        foreach (['type', 'titre', 'createur', 'isbn', 'duree_minutes', 'numero'] as $cle) {
            $valeur = $_POST[$cle] ?? '';
            $valeurs[$cle] = is_string($valeur) ? trim($valeur) : '';
        }

        return $valeurs;
    }

    private function verifierLongueurs(array $valeurs): void
    {
        foreach (['titre' => 'Le titre', 'createur' => 'L\'auteur ou le réalisateur'] as $cle => $libelle) {
            if (mb_strlen($valeurs[$cle]) > self::TEXTE_MAX) {
                throw new DonneesInvalidesException($libelle . ' ne doit pas dépasser ' . self::TEXTE_MAX . ' caractères.');
            }
        }
    }

    /** Retient le résultat de l'action pour la liste, puis redirige (Post/Redirect/Get). */
    private function terminer(string $action, string $titre, string $reference, ?int $id): string
    {
        $this->demarrerSession();
        $_SESSION['flash_document'] = ['action' => $action, 'titre' => $titre, 'reference' => $reference, 'id' => $id];

        header('Location: /admin/documents', true, 303);

        return '';
    }

    private function introuvable(): string
    {
        http_response_code(404);

        return View::render('erreur/404', ['titre' => 'Page introuvable']);
    }

    private function demarrerSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}