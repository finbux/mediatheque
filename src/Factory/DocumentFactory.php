<?php
declare(strict_types=1);

namespace Mediatheque\Factory;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Model\Document;
use Mediatheque\Model\Dvd;
use Mediatheque\Model\Livre;
use Mediatheque\Model\LivreNumerique;
use Mediatheque\Model\Magazine;
use Mediatheque\Model\Statut;

/**
 * Transforme une ligne de la table `documents` en objet Livre, Dvd, Magazine...
 */
class DocumentFactory
{
    public static function depuisLigne(array $ligne): Document
    {
        // Renvoie la valeur d'une colonne, ou lance une exception qui la nomme
        $colonne = function (string $nom) use ($ligne) {
            if (!isset($ligne[$nom])) {
                throw new DonneesInvalidesException('Colonne manquante ou vide : ' . $nom);
            }

            return $ligne[$nom];
        };

        // 1. On choisit la classe selon la colonne `type`
        $document = match ($colonne('type')) {
            'livre'           => new Livre($colonne('titre'), $colonne('createur'), $colonne('isbn')),
            'livre_numerique' => new LivreNumerique($colonne('titre'), $colonne('createur'), $colonne('isbn')),
            'dvd'             => new Dvd($colonne('titre'), $colonne('createur'), (int) $colonne('duree_minutes')),
            'magazine'        => new Magazine($colonne('titre'), (int) $colonne('numero')),
            default           => throw new DonneesInvalidesException('Type de document inconnu : ' . $ligne['type']),
        };

        // 2. On remet l'état tel qu'il est en base : id, référence, statut
        $document->restaurer(
            (int) $colonne('id'),
            $colonne('reference'),
            Statut::from($colonne('statut'))
        );

        return $document;
    }

    /**
     * Fabrique un NOUVEAU document à partir du formulaire d'ajout ($_POST).
     * Les constructeurs appliquent les règles du modèle : une donnée absurde lance DonneesInvalidesException.
     */
    public static function depuisFormulaire(array $donnees): Document
    {
        $texte = fn(string $cle): string => is_string($donnees[$cle] ?? null) ? trim($donnees[$cle]) : '';

        // Un champ numérique arrive toujours sous forme de texte : on vérifie que c'est bien un entier
        $entier = function (string $cle, string $libelle) use ($texte): int {
            $valeur = $texte($cle);

            if ($valeur === '') {
                throw new DonneesInvalidesException($libelle . ' est obligatoire.');
            }

            $entier = filter_var($valeur, FILTER_VALIDATE_INT);
            if ($entier === false) {
                throw new DonneesInvalidesException($libelle . ' doit être un nombre entier.');
            }

            return $entier;
        };

        return match ($texte('type')) {
            'livre'           => new Livre($texte('titre'), $texte('createur'), $texte('isbn')),
            'livre_numerique' => new LivreNumerique($texte('titre'), $texte('createur'), $texte('isbn')),
            'dvd'             => new Dvd($texte('titre'), $texte('createur'), $entier('duree_minutes', 'La durée')),
            'magazine'        => new Magazine($texte('titre'), $entier('numero', 'Le numéro')),
            default           => throw new DonneesInvalidesException('Choisissez un type de document.'),
        };
    }

    /** Valeur de la colonne `type` (et du champ « type » du formulaire) correspondant à la classe de l'objet. */
    public static function cle(Document $d): string
    {
        return match (true) {
            $d instanceof LivreNumerique => 'livre_numerique',   // avant Livre, au cas où il en hérite
            $d instanceof Livre          => 'livre',
            $d instanceof Dvd            => 'dvd',
            $d instanceof Magazine       => 'magazine',
            default                      => throw new \LogicException('Type de document inconnu : ' . $d::class),
        };
    }
}