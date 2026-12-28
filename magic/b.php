<?php

class Mere
{
    static final public function hello()
    {
        echo "Hello world\n";
    }
}

class Fille extends Mere
{
    public static function helloS()
    {
        echo "Hello world depuis la fille\n";
    }
}

$a = new Mere();
$b = new Fille();

//$a->hello();
//$b->hello();

Mere::hello();

?>