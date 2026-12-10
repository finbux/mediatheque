<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use DateTimeImmutable;
use Mediatheque\Exception\EmpruntDejaRenduException;

class Emprunt{

    private ?DateTimeImmutable $dateRetour = null;
    private DateTimeImmutable $dateRetourPrevue;


    
    public function __construct(
        private Document $document, 
        private Membre $membre, 
        private DateTimeImmutable $dateEmprunt)
    {
        $this->dateRetourPrevue = $dateEmprunt->modify('+'.$document->dureePret().' days');
    }

     public function getDocument(): Document
    {
        return $this->document;
    }
     public function getMembre(): Membre
    {
        return $this->membre;
    }
    public function getDateRetourPrevue(): DateTimeImmutable
    {
        return $this->dateRetourPrevue;
    }
    public function estEnCours():bool
    {
        return $this->dateRetour === null;
    }

    public function cloturer(DateTimeImmutable $le):void
    {
        if(!$this->estEnCours()){
            throw new EmpruntDejaRenduException($this->dateRetour);
        }

        $this->dateRetour = $le;
    }

    public function estEnRetard(DateTimeImmutable $au): bool
    {
        $jourAu = $au->setTime(0, 0);
        $jourPrevu = $this->dateRetourPrevue->setTime(0, 0);

        return $jourAu > $jourPrevu;
    }

     public function joursDeRetard(DateTimeImmutable $au): int
    {
        if (!$this->estEnRetard($au)) {
            return 0;
        }

        $jourAu = $au->setTime(0, 0);
        $jourPrevu = $this->dateRetourPrevue->setTime(0, 0);

        // diff() renvoie un objet DateInterval, et ->days est le nombre total de jours.
        return $jourPrevu->diff($jourAu)->days;
    }
}