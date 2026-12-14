<?php

namespace Mediatheque\Model;


use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\EmpruntDejaRenduException;

//Classe abstraite qui ne peut pas etre instancier,
//Les classes filles s'en serviront de base commune
abstract class Document implements Empruntable{

//par défaut un document est disponible
//protected bool $disponible = true;
public Statut $statut = Statut::Disponible;
public const DUREE_PRET = 0;
private ?int $id = null;


//On utilise le trait 
use Horodate;

//Le titre est obligatoire à tout les documents
    public function __construct(private string $titre)
    {
        if (trim($titre) === '') {
                throw new DonneesInvalidesException('Le titre ne peut pas être vide.');
            }
        
            //Utilisation du trait horodate
         $this->initialiseDateCreation();
         
    }

    public function emprunter() : void
        {
            if ($this->statut->estEmprunte()){
                throw new DocumentIndisponibleException();
            }

            $this->statut = Statut::Emprunte;
        }

    public function rendre() : void
    {

        if (!$this->statut->estEmprunte()){
           // throw new EmpruntDejaRenduException();
        }

        $this->statut = Statut::Disponible;
        echo "Le livre a bien été rendu<br>";
    }

    public function estDisponible() : bool
    {
        return $this->statut === Statut::Disponible;
    }

    public function getTitre() : string{
        return $this->titre;
    }

    public function getStatut(): Statut
    {
        return $this->statut;
    }

    public function dureePret(): int
    {
        return static::DUREE_PRET;
    }
    
    public static function depuisTableau(array $donnees): self{
        $type = $donnees['type'] ?? 'Absent';

        return match($type){
            'livre' => new Livre(
            $donnees['titre'],
            $donnees['auteur'],
            $donnees['isbn']
            ),

            'livre_numerique' => new LivreNumerique(
            $donnees['titre'],
            $donnees['auteur'],
            $donnees['isbn']
            ),

            'dvd' => new Dvd(
            $donnees['titre'],
            $donnees['realisateur'],
            $donnees['duree_minutes']
            ),

            'magazine' => new Magazine(
                $donnees['titre'],
                $donnees['numero']
            ),

            default => throw new DonneesInvalidesException(
            'Type de document inconnu : ' . $type
            ),
        };
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    
    //Fonction abstraite à definir dans les classes filles
    abstract public function type(): string;
    abstract public function createur(): string;

}