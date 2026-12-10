<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteEmpruntsException;

class Membre{

//Déclaration du tableau des emprunts
private array $emprunts = [];

//Emprunt max par un membre
public const MAX_EMPRUNTS = 3;

public function __construct(
    private string $nom,
    private string $email,
    
){
    //On vérifie si le mail est valide
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        throw new DonneesInvalidesException("Mail invalide");
    }
    if($nom == ''){
        throw new DonneesInvalidesException("Le nom ne peut pas etre vide");
    }

}

public function ajouterEmprunt(Empruntable $e):void{
    //On verifie si le tab emprunt ne comporte pas 3 éléments
        if(count($this->emprunts) >= self::MAX_EMPRUNTS){
             throw new LimiteEmpruntsException("Nombre maximum d'emprunts atteint.");
        }

        //On empreinte le document
        $e->emprunter();
        //On le rajoute au tableau
        $this->emprunts[] = $e;
    }

public function retirerEmprunt(Empruntable $e)
{   
    //On recherche le docment dans le tableau
    $index = array_search($e, $this->emprunts, true);

    //Si il le trouve pas on avertit l'utilisateur
    if ($index === false) {
        throw new DonneesInvalidesException("Ce livre n'est pas emprunté par ce membre");
    }
    //On supprime du tableau emprunt
    unset($this->emprunts[$index]);
    //On remet les index dans l'ordre
    $this->emprunts = array_values($this->emprunts);
    //On met a jour le statut disponible
    $e->rendre();
}

public function peutEmprunter(): bool
{
    return $this->nombreEmprunts() < self::MAX_EMPRUNTS;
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

}