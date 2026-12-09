<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

 use Mediatheque\Model\{Document, Livre,LivreNumerique, Dvd, Magazine,
Membre};

try{
$documents = [
    new Livre('Dune', 'Frank Herbert', '978-2266320481'),
    new Dvd('Le Voyage de Chihiro', 'Hayao Miyazaki', 125),
    new Magazine('Revue Horizons', 12),
    new LivreNumerique('Dune (numérique)', 'Frank Herbert', '978-2266320481'),
];
}
catch(InvalidArgumentException $e){
      echo $e->getMessage();
      exit();
}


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
try{
    $jeremy->ajouterEmprunt($documents[1]);
    $jeremy->ajouterEmprunt($documents[3]);
    $jeremy->ajouterEmprunt($documents[3]);


    echo $jeremy->getNom().'a emprunté : ';
    echo "<br>";
    foreach( $jeremy->getEmprunts() as $e){
        echo $e.'<br>';
    }
}
catch(LogicException $e){
    echo $e->getMessage();
}



