<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteEmpruntsException;


class Membre{

//Déclaration du tableau des emprunts
private array $emprunts = [];


public function __construct(
    private string $nom,
    private string $email,
    private Profile $profile = Profile::Standard
    
){
    //On vérifie si le mail est valide
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        throw new DonneesInvalidesException("Mail invalide");
    }
    if($nom == ''){
        throw new DonneesInvalidesException("Le nom ne peut pas etre vide");
    }

}

public function ajouterEmprunt(Empruntable $doc):void{
    //On verifie si le tab emprunt n'a pas atteint sa limite
        if (!$this->peutEmprunter()) {
        throw new LimiteEmpruntsException($this->profile->limiteEmprunt());
    }

        //On empreinte le document
        $doc->emprunter();
        //On le rajoute au tableau
        $this->emprunts[] = $doc;
    }

public function retirerEmprunt(Empruntable $doc)
{   
    //On recherche le docment dans le tableau
    $index = array_search($doc, $this->emprunts, true);

    //Si il le trouve pas on avertit l'utilisateur
    if ($index === false) {
        throw new DonneesInvalidesException("Ce livre n'est pas emprunté par ce membre");
    }
    //On supprime du tableau emprunt
    unset($this->emprunts[$index]);
    //On remet les index dans l'ordre
    $this->emprunts = array_values($this->emprunts);
    //On met a jour le statut disponible
    $doc->rendre();
}

public function peutEmprunter(): bool
{
        return $this->nombreEmprunts() < $this->profile->limiteEmprunt();

}

public function getEmprunts(): array{
    return $this->emprunts;
}

public function nombreEmprunts(): int{
    return count($this->emprunts);
}

public function getNom(): string{
    return $this->nom;
}

public function getProfile(): Profile
{
    return $this->profile;
}

}