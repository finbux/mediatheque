<?php
declare(strict_types=1);
namespace Mediatheque\Model;

class Magazine extends Document{
    public const DUREE_PRET = 3;
    public const PREFIXE = "MAG";
    private int $numero;

    public function __construct(string $titre,int $numero){
        $this->numero = Validation::entierPositif($numero,"Le numéro");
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