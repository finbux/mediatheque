<?php
declare(strict_types=1);
namespace Mediatheque\Model;

class Magazine extends Document{
    public const DUREE_PRET = 3;
    public const PREFIXE = "LIV";

    public function __construct(string $titre,private int $numero){
        Parent::__construct($titre);

    }

    public function type(): string
   {
      return 'Magazine';
   }
    
    public function getNumero(): Int{
        return $this->numero;
    }

    public function __toString(): string
    {
        return $this->getTitre() . ' n° ' . $this->numero . ' ' . $this->getStatut()->label();
    }
    public function createur(): string
    {
        return '–';
    }

}