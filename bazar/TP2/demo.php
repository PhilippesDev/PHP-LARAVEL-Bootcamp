<?php

require_once __DIR__ . "/GestionnaireDocument.php";
require_once __DIR__ . "/StockageLocal.php";
require_once __DIR__ . "/StockageCloud.php";
require_once __DIR__ . "/StockageBaseDeDonnees.php";

$nom = "Test.txt";
$contenu = "Bonjour le monde !";

$stockages = [
    new StockageLocal(),
    new StockageCloud(),
    new StockageBaseDeDonnees(),
];

foreach ($stockages as $stockage) {
    $gestionnaire = new GestionnaireDocument($stockage);
    echo $gestionnaire->sauvegarder($nom, $contenu) . PHP_EOL;
}
