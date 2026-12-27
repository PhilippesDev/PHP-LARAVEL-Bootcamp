<?php

namespace Email;

require_once __DIR__ . '/notifications.php';

class EmailNotif implements \Notification
{
    public function envoyer(string $message) : bool
    {
        echo "Email envoyé : {$message}";
        return true;
    }

}

?>