<?php
declare(strict_types=1);
spl_autoload_register(function (string $classe): void {
require_once __DIR__ . '/src/' . $classe . '.php';
});

$livre = new Livre('Dune','Franck Herbert','23237823890283');
$livre2 = new Livre('Foundation','Isaac Asimov','232378223890283');

$livre2->emprunter();

echo $livre;
echo "<br>";
echo $livre2;