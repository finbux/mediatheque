<?php 
declare(strict_types=1);

namespace Mediatheque\Model;

//Livre étend de la classe abstraite Document
class Livre extends Document{    
   public const DUREE_PRET = 21;
   public const PREFIXE = 'LIV';

   private string $auteur;
   private string $isbn;

  //champs obligatoire lors de l'instanciation
   public function __construct(
    string $titre,
    string $auteur,
    string $isbn)
   {
      $this->auteur = Validation::texte($auteur,"L'auteur");
      $this->isbn = Validation::isbn($isbn);
      parent::__construct($titre);
   }


   //On definit la classe abstraite
   public function type(): string
   {
      return 'Livre';
   }
   
    public function getAuteur()
    {
       return $this->auteur;
    }

    public function getIsbn()
    {
       return $this->isbn;
    }

    public function __toString(): string
    {
        return $this->getTitre() . ' — ' . $this->auteur . ' ' . $this->getStatut()->label();
    }

    public function createur(): string
   {
      return $this->auteur;
   }

}