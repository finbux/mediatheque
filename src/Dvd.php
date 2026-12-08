<?php
declare(strict_types=1);

require_once __DIR__.'/Document.php';

class Dvd extends Document{

    //à l'instanciation on definir les champs suivants :
	public function __construct(string $titre,private string $realisateur,private int $dureeMinutes)
    {
        //On doit definir titre à l'instanciation
        parent::__construct($titre);

        //La durée du film doit être entre 1 et 600 minutes
        if($dureeMinutes < 1 || $dureeMinutes > 600)
        {
            throw New InvalidArgumentException('La durée d\'un film doit etre comprise 
            entre 1 et 600 minutes');
        }
    }
    //On définit le type obligatoirement
    public function type(): string
   {
      return 'DVD';
   }

    #[Override]
    //On définit la durée obligatoirement
    public function dureePret(): int
    {
        return 7;
    }
    
    public function __toString(): string
    {
        return $this->getTitre() . ' — ' . $this->realisateur . ', '
            . $this->dureeMinutes . ' min ' . $this->libelleStatut();
    }




}