<?php
namespace Mediatheque\Model;

Interface Empruntable
{
    //On définit toutes les actions possibles
    public function emprunter(): void;
    public function rendre(): void;
    public function estDisponible(): bool;
    public function dureePret(): int;
}