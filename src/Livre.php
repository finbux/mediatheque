<?php 
declare(strict_types=1);

class Livre{

    
    private $disponible = true;

    public function __construct(
        private string $titre,
        private string $auteur,
        private string $isbn,
    ){}
    
      
    public function getTitre()
    {
       return $this->titre;
    }

    public function getAuteur()
    {
       return $this->auteur;
    }

    public function getIsbn()
    {
       return $this->isbn;
    }

    public function disponible() : bool
    {
        return $this->disponible;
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

    public function __toString() : string
    {
        if($this->disponible){
            return $this->titre.' - '.$this->auteur.'[Disponible]';
        }else{
           return $this->titre.' - '.$this->auteur.'[emprunté]';
        }
    
    }

}