<?php

class Mere
{
    static public function hello()
    {
        echo "Hello world\n";
    }
}

class Fille extends Mere
{
    public static function hello()
    {
        echo "Hello world depuis la fille\n";
    }
}

class Filleb extends Mere
{
    public static function hello()
    {
        echo "Hello world depuis la fille b\n";
    }
}

class Usage
{
    public Mere $instance;

    public function __construct(Mere $i)
    {
        $this->instance = $i;
    }

    public function sayhello()
    {
        $this->instance->hello();
    }
}

$instancefille = new Filleb();

echo get_class($instancefille);

if($instancefille instanceof Mere)
    echo "VRAI";


(new Usage($instancefille)->sayhello());


?>