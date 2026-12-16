<?php
declare(strict_types=1);

namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;

/**
 * Contrôles réutilisés par les constructeurs du modèle.
 * Chaque méthode renvoie la valeur nettoyée, ou lance DonneesInvalidesException.
 */
final class Validation
{
    /** Texte obligatoire : les espaces autour sont retirés, une chaîne vide est refusée. */
    public static function texte(string $valeur, string $champ): string
    {
        $valeur = trim($valeur);

        if ($valeur === '') {
            throw new DonneesInvalidesException($champ . ' ne peut pas être vide.');
        }

        return $valeur;
    }

    /** Entier strictement positif (numéro de magazine, durée en minutes...). */
    public static function entierPositif(int $valeur, string $champ): int
    {
        if ($valeur < 1) {
            throw new DonneesInvalidesException($champ . ' doit être un entier supérieur à zéro.');
        }

        return $valeur;
    }

    /** ISBN-10 ou ISBN-13, tirets et espaces tolérés. Renvoie l'ISBN sans tirets. */
    public static function isbn(string $isbn): string
    {
        $nettoye = strtoupper(str_replace(['-', ' '], '', $isbn));

        $valide = match (strlen($nettoye)) {
            10      => self::isbn10Valide($nettoye),
            13      => self::isbn13Valide($nettoye),
            default => false,
        };

        if (!$valide) {
            throw new DonneesInvalidesException('ISBN invalide : ' . $isbn);
        }

        return $nettoye;
    }

    private static function isbn10Valide(string $isbn): bool
    {
        // 9 chiffres, puis un chiffre ou X (qui vaut 10)
        if (preg_match('/^\d{9}[\dX]$/', $isbn) !== 1) {
            return false;
        }

        $somme = 0;
        for ($i = 0; $i < 10; $i++) {
            $valeur = $isbn[$i] === 'X' ? 10 : (int) $isbn[$i];
            $somme += (10 - $i) * $valeur;   // poids 10, 9, 8 ... 1
        }

        return $somme % 11 === 0;
    }

    private static function isbn13Valide(string $isbn): bool
    {
        if (preg_match('/^\d{13}$/', $isbn) !== 1) {
            return false;
        }

        $somme = 0;
        for ($i = 0; $i < 13; $i++) {
            $somme += (int) $isbn[$i] * ($i % 2 === 0 ? 1 : 3);   // poids 1, 3, 1, 3 ...
        }

        return $somme % 10 === 0;
    }
}   