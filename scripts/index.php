<?php
declare(strict_types=1);
require __DIR__ . '../vendor/autoload.php';

use Mediatheque\Exception\MediathequeException;
 use Mediatheque\Model\{Document, Livre,LivreNumerique, Dvd, Emprunt, Magazine,
Membre};

try{
$documents = [
    new Livre('Dune', 'Frank Herbert', '978-2266320481'),
    new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125),
    new Magazine('Revue Horizons', 12),
    new LivreNumerique('Dune (numérique)', 'Frank Herbert', '978-2266320481'),
];




$membres = [
    new Membre('Jérémy','finbux@gmail.com'),
    new Membre('Pauline','pauline@gmail.com'),
];


foreach ($documents as $doc) {
    echo $doc->type() . ' - ' . $doc->dureePret() . ' jours - ' . $doc . ' - créé le ' . $doc->getDateCreation()->format('d/m/Y H:i') . '<br>';
}
echo "<hr>";
$jeremy = $membres[0]   ;
echo "<br>";
    $jeremy->ajouterEmprunt($documents[1]);
    $jeremy->ajouterEmprunt($documents[3]);
    $jeremy->ajouterEmprunt($documents[3]);



    echo $jeremy->getNom().'a emprunté : ';
    echo "<br>";
    foreach( $jeremy->getEmprunts() as $e){
        echo $e.'<br>';
    }

}
catch(MediathequeException $e){
      echo $e->getMessage();
      exit();
}

$emprunt = new Emprunt($documents[0],$membres[0],new DateTimeImmutable('2026-03-03 10:00'));
$emprunt2 = new Emprunt($documents[1],$membres[0],new DateTimeImmutable('2026-03-03 10:00'));

echo $emprunt->getDateRetourPrevue()->format('d/m/Y');    
echo "<br>";
echo $emprunt2->getDateRetourPrevue()->format('d/m/Y');     



