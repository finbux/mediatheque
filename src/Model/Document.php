<?php

namespace Mediatheque\Model;


use Mediatheque\Exception\DocumentIndisponibleException;
use Mediatheque\Exception\DocumentNonEmprunteException;
use Mediatheque\Exception\DonneesInvalidesException;

//Classe abstraite qui ne peut pas etre instancier,
//Les classes filles s'en serviront de base commune
abstract class Document implements Empruntable{

//par défaut un document est disponible
//protected bool $disponible = true;
private Statut $statut = Statut::Disponible;
public const DUREE_PRET = 0;
public const PREFIXE = '';
private static array $compteurs = [];
private string $reference;
private ?int $id = null;


//On utilise le trait 
use Horodate;

//Le titre est obligatoire à tout les documents
    public function __construct(private string $titre)
    {
        $this->titre = Validation::texte($titre,"Le titre");
        self::$compteurs[static::PREFIXE] = (self::$compteurs[static::PREFIXE] ?? 0) + 1;
        $this->reference = sprintf('%s-%06d', static::PREFIXE, self::$compteurs[static::PREFIXE]);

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
           throw new DocumentNonEmprunteException();
        }

        $this->statut = Statut::Disponible;
    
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
    
    public static function depuisTableau(array $donnees): self
    {
    // Renvoie la valeur d'une colonne, ou lance une exception qui la nomme
    $colonne = function (string $nom) use ($donnees) {
        if (!isset($donnees[$nom])) {
            throw new DonneesInvalidesException('Colonne manquante ou vide : ' . $nom);
        }

        return $donnees[$nom];
    };

    return match ($colonne('type')) {
        'livre'           => new Livre($colonne('titre'), $colonne('createur'), $colonne('isbn')),
        'livre_numerique' => new LivreNumerique($colonne('titre'), $colonne('createur'), $colonne('isbn')),
        'dvd'             => new Dvd($colonne('titre'), $colonne('createur'), (int) $colonne('duree_minutes')),
        'magazine'        => new Magazine($colonne('titre'), (int) $colonne('numero')),
        default           => throw new DonneesInvalidesException('Type de document inconnu : ' . $donnees['type']),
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

    public function restaurer(int $id, string $reference, Statut $statut): void
    {
        $this->id = $id;
        $this->reference = $reference;
        $this->statut = $statut;
    }

    public function getReference()
    {
        return $this->reference;
    }

    public function estPartageable(): bool
    {
        return false;
    }
    
    //Fonction abstraite à definir dans les classes filles
    abstract public function type(): string;
    abstract public function createur(): string;

}