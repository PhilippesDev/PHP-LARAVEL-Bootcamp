<?php

interface Notification
{
    public function envoyer(string $message) : bool;
}

?>