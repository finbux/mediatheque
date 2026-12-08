<?php
declare(strict_types=1);
require_once __DIR__ . '/Empruntable.php';
require_once __DIR__ . '/Horodate.php';


//Classe abstraite qui ne peut pas etre instancier,
//Les classes filles s'en serviront de base commune
abstract class Document implements Empruntable{

protected bool $disponible = true;

use Horodate;

//Le titre est obligatoire à tout les documents
    public function __construct(private string $titre)
    {
        if (trim($titre) === '') {
                throw new InvalidArgumentException('Le titre ne peut pas être vide.');
            }

         $this->initialiseDateCreation();
         
    }

    public function emprunter() : void
        {
            if(!$this->disponible){
                throw new LogicException("Déja Emprunté");
            }

            $this->disponible = false;
        }

    public function rendre() : void
    {
        if($this->disponible){
            throw new LogicException("Déja rendu");
        }

        $this->disponible = true;
        echo "Le livre a bien été rendu<br>";
    }

    public function disponible() : bool
    {
        return $this->disponible;
    }

    public function getTitre() : string{
        return $this->titre;
    }

    protected function libelleStatut(): string
    {
        return $this->disponible() ? '[disponible]' : '[emprunté]';
    }

    //Foction abstraite à definir dans les classes filles
    abstract public function dureePret(): int;
    abstract public function type(): string;
    

}