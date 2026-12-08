<?php
declare(strict_types=1);

require_once __DIR__.'/Document.php';

class Magazine extends Document{

    public function __construct(string $titre,private int $numero){
        Parent::__construct($titre);

    }

    public function type(): string
   {
      return 'Magazine';
   }
    #[Override]
    public function dureePret(): int
    {
        return 3;
    }

    public function getNumero(): Int{
        return $this->numero;
    }

    public function __toString(): string
    {
        return $this->getTitre() . ' n° ' . $this->numero . ' ' . $this->libelleStatut();
    }

}