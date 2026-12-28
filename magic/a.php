<?php

class Compare
{
    public function __invoke($a, $b)
    {
        return $a === $b;
    }
}

$comp = new Compare();

var_dump($comp(2,2));


?>