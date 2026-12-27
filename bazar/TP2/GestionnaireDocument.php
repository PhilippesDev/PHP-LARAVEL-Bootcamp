<?php

require_once __DIR__ . "/StockageInterface.php";

class GestionnaireDocument
{
    private StockageInterface $stockage;

    public function __construct(StockageInterface $stockage)
    {
        $this->stockage = $stockage;
    }

    public function sauvegarder(string $nom, string $contenu): string
    {
        return $this->stockage->sauvegarder($nom, $contenu);
    }
}

