<?php

namespace Mediatheque\Exception;


use DateTimeInterface;


class EmpruntDejaRenduException extends MediathequeException
{
    
    public function __construct(DateTimeInterface $dateRetour)
    {
        // format('d/m/Y') donne une date lisible, par exemple 10/03/2026.
        parent::__construct(
            'Ce document a déjà été rendu le ' . $dateRetour->format('d/m/Y') . '.'
        );
    }
}