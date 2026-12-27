<?php

namespace Sms;

require_once __DIR__ . '/notifications.php';

class SmsNotif implements \Notification
{
    public function envoyer(string $message) : bool
    {
        echo "SMS envoyé : {$message}";
        return true;
    }
}

?>