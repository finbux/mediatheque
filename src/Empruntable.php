<?php

Interface Empruntable
{
    //On définit toutes les actions possibles
    public function emprunter(): void;
    public function rendre(): void;
    public function disponible(): bool;
    public function dureePret(): int;
}