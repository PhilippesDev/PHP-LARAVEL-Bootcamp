<?php

declare(strict_types=1);

interface PaiementInterface
{
    public function payer(float $montant): string;
}

class StripePaiement implements PaiementInterface
{
    public function payer(float $montant): string
    {
        return "Paiement de {$montant} EUR via Stripe";
    }
}

class PayPalPaiement implements PaiementInterface
{
    public function payer(float $montant): string
    {
        return "Paiement de {$montant} EUR via PayPal";
    }
}

class OrangeMoneyPaiement implements PaiementInterface
{
    public function payer(float $montant): string
    {
        return "Paiement de {$montant} EUR via Orange Money";
    }
}

class Commande
{
    public function validerPaiement(PaiementInterface $paiement, float $montant): string
    {
        return $paiement->payer($montant);
    }
}

$commande = new Commande();

echo $commande->validerPaiement(new StripePaiement(), 50.0) . PHP_EOL;
echo $commande->validerPaiement(new PayPalPaiement(), 50.0) . PHP_EOL;
echo $commande->validerPaiement(new OrangeMoneyPaiement(), 50.0) . PHP_EOL;
