<?php

include_once __DIR__ . '/EmailNotif.php';
include_once __DIR__ . '/PushNotif.php';
include_once __DIR__ . '/SmsNotif.php';

class Utilisateur
{

    public function notifier(Notification $moyen, string $message)
    {
        return $moyen->envoyer($message);
    }

}

$utilisateur = new Utilisateur();

$utilisateur->notifier(new Email\EmailNotif(), "Votre commande a été correctement envoyé !" . "\n");
$utilisateur->notifier(new Sms\SmsNotif(), "Votre commande a été correctement envoyé !" . "\n");
$utilisateur->notifier(new Push\PushNotif(), "Votre commande a été correctement envoyé !" . "\n");



?>