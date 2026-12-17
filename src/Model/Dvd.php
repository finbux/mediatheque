<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;

class Dvd extends Document{
   public const DUREE_PRET = 7;
    public const PREFIXE = 'DVD';
    private string $realisateur;
    private int $dureeMinutes;

    //à l'instanciation on definir les champs suivants :
	public function __construct(string $titre,string $realisateur,int $dureeMinutes)
    {
        $this->realisateur = Validation::texte($realisateur,"Le réalisateur");
        $this->dureeMinutes = Validation::entierPositif($dureeMinutes,'La durée');
        //On doit definir titre à l'instanciation
        parent::__construct($titre);

        //La durée du film doit être entre 1 et 600 minutes
        if($dureeMinutes < 1 || $dureeMinutes > 600)
        {
            throw New DonneesInvalidesException('La durée d\'un film doit etre comprise 
            entre 1 et 600 minutes');
        }
    }
    //On définit le type obligatoirement
    public function type(): string
   {
      return 'DVD';
   }

    public function __toString(): string
    {
        return $this->getTitre() . ' — ' . $this->realisateur . ', '
            . $this->dureeMinutes . ' min ' . $this->getStatut()->label();
    }

    public function createur(): string
    {
    return $this->realisateur;
    }

    public function getDureeMinutes(): int{
        return $this->dureeMinutes;
    }




}