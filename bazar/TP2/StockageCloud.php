<?php

require_once __DIR__ . "/StockageInterface.php";

class StockageCloud implements StockageInterface
{
    public function sauvegarder(string $nom, string $contenu) : string{
        $max = 30;
        $extrait = strlen($contenu) > $max ? mb_substr($contenu, $max) . "..." : $contenu;

        return "Fichier {$nom} sauvegardé en cloud. Extrait de contenu : {$extrait}";
        
    }
}


?>