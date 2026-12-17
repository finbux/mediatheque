<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use DateTimeImmutable;
use Mediatheque\Exception\EmpruntDejaRenduException;

class Emprunt{

    //Identité en base : vide tant que l'emprunt n'est pas relu depuis la table
    private ?int $id = null;

    private ?DateTimeImmutable $dateRetour = null;
    private DateTimeImmutable $dateRetourPrevue;



    public function __construct(
        private Document $document,
        private Membre $membre,
        private DateTimeImmutable $dateEmprunt)
    {
        $this->dateRetourPrevue = $dateEmprunt->modify('+'.$document->dureePret().' days');
    }

    //Remet l'emprunt tel qu'il est en base (utilisé par le repository).
    //Le retour prévu est celui qui a été enregistré, pas recalculé :
    //la durée de prêt du document a pu changer depuis.
    public function restaurer(int $id, DateTimeImmutable $dateRetourPrevue, ?DateTimeImmutable $dateRetour): void
    {
        $this->id = $id;
        $this->dateRetourPrevue = $dateRetourPrevue;
        $this->dateRetour = $dateRetour;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

     public function getDocument(): Document
    {
        return $this->document;
    }
     public function getMembre(): Membre
    {
        return $this->membre;
    }
    public function getDateEmprunt(): DateTimeImmutable
    {
        return $this->dateEmprunt;
    }
    public function getDateRetourPrevue(): DateTimeImmutable
    {
        return $this->dateRetourPrevue;
    }
    //Date de retour effective : null tant que le document n'est pas rendu
    public function getDateRetour(): ?DateTimeImmutable
    {
        return $this->dateRetour;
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