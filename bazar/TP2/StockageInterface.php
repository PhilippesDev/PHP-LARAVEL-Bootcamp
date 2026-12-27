<?php

interface StockageInterface {
    function sauvegarder(string $nom, string $contenu) : string;
}


?>