<?php

namespace Push;

require_once __DIR__ . '/notifications.php';

class PushNotif implements \Notification
{
    public function envoyer(string $message) : bool
    {
        echo "Notification poussée : {$message}";
        return true;
    }
}

?>