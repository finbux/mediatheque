<?php
declare(strict_types=1);

namespace Mediatheque\Model;

enum Profile: string
{
    case Jeune = 'jeune';
    case Standard = 'standard';
    case Plus = 'plus';

    public function libelle(): string
    {
        return match ($this) {
            self::Jeune    => 'Jeune',
            self::Standard => 'Standard',
            self::Plus     => 'Plus',
        };
    }

    public function precision(): ?string
    {
        return match ($this) {
            self::Jeune => 'moins de 18 ans',
            default     => null,
        };
    }

    /** Nom complet : « Jeune (moins de 18 ans) », « Standard », « Plus ». */
    public function libelleComplet(): string
    {
        $precision = $this->precision();

        return $precision === null ? $this->libelle() : $this->libelle() . ' (' . $precision . ')';
    }

    /** Total d'emprunts simultanés, tous documents confondus. */
    public function limiteEmprunt(): int
    {
        return match ($this) {
            self::Jeune    => 4,
            self::Standard => 3,
            self::Plus     => 6,
        };
    }

    /** Dont DVD : nombre maximum de DVD empruntés en même temps. */
    public function limiteDvd(): int
    {
        return match ($this) {
            self::Jeune    => 1,
            self::Standard => 1,
            self::Plus     => 2,
        };
    }

    /** Réservations actives (pas encore utilisé : les réservations n'existent pas encore). */
    public function limiteReservations(): int
    {
        return 2;
    }
}