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
}