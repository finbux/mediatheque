<?php
declare(strict_types=1);

namespace Mediatheque\Model;

/** Un compte du personnel (le bibliothécaire qui se connecte à l'administration). */
final class Utilisateur
{
    public function __construct(
        private int $id,
        private string $nom,
        private string $hash,   // empreinte du mot de passe, jamais le mot de passe lui-même
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getHash(): string
    {
        return $this->hash;
    }
}
