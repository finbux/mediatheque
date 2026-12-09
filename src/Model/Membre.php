<?php
declare(strict_types=1);
namespace Mediatheque\Model;
use InvalidArgumentException;
use LogicException;

class Membre{

//Déclaration du tableau des emprunts
private array $emprunts = [];

//Emprunt max par un membre
private const MAX_EMPRUNTS = 3;

public function __construct(
    private string $nom,
    private string $email,
    
){
    //On vérifie si le mail est valide
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        throw new InvalidArgumentException("Mail invalide  <br>");
    }

}

public function ajouterEmprunt(Empruntable $e):void{
    //On verifie si le tab emprunt ne comporte pas 3 éléments
        if(count($this->emprunts) >= self::MAX_EMPRUNTS){
             throw new LogicException("Nombre maximum d'emprunts atteint. <br>");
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
        throw new LogicException("Ce livre n'est pas emprunté par ce membre. <br>");
    }
    //On supprime du tableau emprunt
    unset($this->emprunts[$index]);
    //On remet les index dans l'ordre
    $this->emprunts = array_values($this->emprunts);
    //On met a jour le statut disponible
    $e->rendre();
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