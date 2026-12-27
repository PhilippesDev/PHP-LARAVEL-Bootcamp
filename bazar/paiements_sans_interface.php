<?php

declare(strict_types=1);

class StripePaiement
{
    public function payerAvecStripe(float $montant): string
    {
        return "Paiement de {$montant} EUR via Stripe";
    }
}

class PayPalPaiement
{
    public function payerAvecPayPal(float $montant): string
    {
        return "Paiement de {$montant} EUR via PayPal";
    }
}

class OrangeMoneyPaiement
{
    public function payerAvecOrangeMoney(float $montant): string
    {
        return "Paiement de {$montant} EUR via Orange Money";
    }
}

class Commande
{
    public function validerPaiement(
        StripePaiement|PayPalPaiement|OrangeMoneyPaiement $paiement,
        float $montant
    ): string {
        if ($paiement instanceof StripePaiement) {
            return $paiement->payerAvecStripe($montant);
        }

        if ($paiement instanceof PayPalPaiement) {
            return $paiement->payerAvecPayPal($montant);
        }

        if ($paiement instanceof OrangeMoneyPaiement) {
            return $paiement->payerAvecOrangeMoney($montant);
        }

        throw new InvalidArgumentException('Prestataire de paiement inconnu');
    }
}

$commande = new Commande();

echo $commande->validerPaiement(new StripePaiement(), 50.0) . PHP_EOL;
echo $commande->validerPaiement(new PayPalPaiement(), 50.0) . PHP_EOL;
echo $commande->validerPaiement(new OrangeMoneyPaiement(), 50.0) . PHP_EOL;
