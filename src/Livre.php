<?php 
declare(strict_types=1);

require_once __DIR__ . '/Document.php';

//Livre étend de la classe abstraite Document
class Livre extends Document{    
      
  //champs obligatoire lors de l'instanciation
   public function __construct(
    string $titre,
    private string $auteur,
    private string $isbn)
   {
        parent::__construct($titre);
   }

   #[Override]
   //On definit la classe abstraite
   public function type(): string
   {
      return 'Livre';
   }
   //On definit la classe abstraite
   public function dureePret(): int
   {
        return 21;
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
        return $this->getTitre() . ' — ' . $this->auteur . ' ' . $this->libelleStatut();
    }

}