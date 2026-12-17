<?php
declare(strict_types=1);

namespace Mediatheque\Model;

use DateTimeImmutable;

/**
 * Un emprunt non rendu, tel qu'on l'affiche dans la gestion des emprunts :
 * lecture seule, avec les informations du document et du membre.
 */
final class EmpruntEnCours
{
    public function __construct(
        public readonly int $id,
        public readonly int $documentId,
        public readonly string $reference,
        public readonly string $titre,
        public readonly int $membreId,
        public readonly string $nomMembre,
        public readonly string $numeroCarte,
        public readonly DateTimeImmutable $empruntLe,
        public readonly DateTimeImmutable $retourPrevuLe
    ) {
    }

    /** Nombre de jours de retard à la date donnée (0 si le retour n'est pas encore dépassé). */
    public function joursDeRetard(DateTimeImmutable $au): int
    {
        // %r = signe : positif quand « $au » est après la date de retour prévue
        return max(0, (int) $this->retourPrevuLe->diff($au)->format('%r%a'));
    }

    public function estEnRetard(DateTimeImmutable $au): bool
    {
        return $this->joursDeRetard($au) > 0;
    }
}