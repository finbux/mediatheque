<?php
declare(strict_types=1);
namespace Mediatheque\Model;
use DateTimeImmutable;

Trait Horodate{
    private DateTimeImmutable $dateCreation;

    private function initialiseDateCreation(): void{
       $this->dateCreation = new DateTimeImmutable;
    }

    public function getDateCreation(): DateTimeImmutable{
        return $this->dateCreation;
    }
}