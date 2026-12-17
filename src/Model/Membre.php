<?php
declare(strict_types=1);
namespace Mediatheque\Model;

use Mediatheque\Exception\DonneesInvalidesException;
use Mediatheque\Exception\LimiteEmpruntsException;
use Mediatheque\Exception\LimiteDvdException;       


class Membre{

//Déclaration du tableau des emprunts
private array $emprunts = [];

//Identité en base : vides tant que le membre n'est pas enregistré
private ?int $id = null;
private ?string $numeroCarte = null;


public function __construct(
    private string $nom,
    private string $email,
    private Profile $profile = Profile::Standard

){
    //On vérifie si le mail est valide
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        throw new DonneesInvalidesException("Mail invalide");
    }

    $this->nom = Validation::texte($nom, 'Le nom');

}

//Remet l'identité telle qu'elle est en base (utilisé par le repository)
public function restaurer(int $id, string $numeroCarte): void
{
    $this->id = $id;
    $this->numeroCarte = $numeroCarte;
}
/** Remet la liste des documents actuellement empruntés, telle qu'elle est en base (utilisé par le repository). */
public function restaurerEmprunts(array $documents): void
{
    $this->emprunts = $documents;
}

public function getId(): ?int
{
    return $this->id;
}

public function getNumeroCarte(): ?string
{
    return $this->numeroCarte;
}

public function ajouterEmprunt(Empruntable $doc):void{
    //On verifie si le tab emprunt n'a pas atteint sa limite
        if (!$this->peutEmprunter()) {
        throw new LimiteEmpruntsException($this->profile->limiteEmprunt());
    }
    if ($doc instanceof Dvd && !$this->peutEmprunterDvd()) {
    throw new LimiteDvdException($this->profile);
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

public function nombreDvd(): int
{
    return count(array_filter($this->emprunts, fn($doc) => $doc instanceof Dvd));
}

public function peutEmprunterDvd(): bool
{
    return $this->nombreDvd() < $this->profile->limiteDvd();
}

public function changerProfil(Profile $profile): void
{
    $this->profile = $profile;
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

public function getEmail(): string{
    return $this->email;
}

}