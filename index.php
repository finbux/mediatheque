<?php
declare(strict_types=1);
spl_autoload_register(function (string $classe): void {
require_once __DIR__ . '/src/' . $classe . '.php';
});

echo "<h3> Ajout des livres </h3>";
try{
    $livre = new Livre('Dune','Franck Herbert','23237823890283');
    $livre2 = new Livre('Foundation','Isaac Asimov','232378223890283');
    $livre3 = new Livre('hunger games','Suzanne Collins','232378223890283');
    $livre4 = new Livre('Harry potter','J. K. Rowling','232378223890283');
}
catch(LogicException $e){
     echo $e->getMessage();
}

echo "<hr>";

echo "<h3> Ajout des membres </h3>";
try {
$membre = new Membre('Jérémy','finbux@gmail.com');
$membre = new Membre('Pauline','finbuxdzdzgmail.com');
}
catch (LogicException $e) {
    echo $e->getMessage(); // email invalide
}


try {
    $livre->emprunter();
    echo $livre;
    echo "<br>";
    $livre->emprunter();
    
} catch (LogicException $e) {
    echo $e->getMessage(); // Déjà emprunté.
}
echo "<br>";
try {
    $livre2->emprunter();
    echo $livre2;
    $livre2->rendre();
    echo "<br>";
    echo $livre2;
} catch (LogicException $e) {
    echo $e->getMessage(); // Déjà emprunté.
}

echo "<br>";

try {
    $membre->ajouterEmprunt($livre2);
    $membre->ajouterEmprunt($livre3);
    $membre->ajouterEmprunt($livre4);
    $membre->ajouterEmprunt($livre2);
    $livres_empruntes = $membre->getEmprunts();

    echo $membre->getNom().' a emprunté :';
    echo '<ul>';
    foreach($livres_empruntes as $livre){
        echo'
           
                <li>'.$livre->getTitre().'</li>
            
        ';
    }
    echo "</ul>";

} catch (LogicException $e) {
    echo $e->getMessage(); // Déjà emprunté.
}


