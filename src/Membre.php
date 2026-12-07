<?php
declare(strict_types=1);
require_once 'Livre.php';

class Membre{

/** @var Livre[] */
public array $emprunts = [];

private const MAX_EMPRUNTS = 3;

public function __construct(
    private string $nom,
    private string $email,
    
){
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        throw new InvalidArgumentException("Mail invalide  <br>");
    }

}

public function ajouterEmprunt(Livre $livre):void{
        if(count($this->emprunts) >= self::MAX_EMPRUNTS){
             throw new LogicException("Nombre maximum d'emprunts atteint. <br>");
        }

        $livre->emprunter();
        $this->emprunts[] = $livre;
    }

public function retirerEmprunt(Livre $livre)
{
    $index = array_search($livre, $this->emprunts, true);
    if ($index === false) {
        throw new LogicException("Ce livre n'est pas emprunté par ce membre. <br>");
    }
    unset($this->emprunts[$index]);
    $this->emprunts = array_values($this->emprunts);
    $livre->rendre();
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