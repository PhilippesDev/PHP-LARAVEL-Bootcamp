<?php

class Compare
{
    private $a = 5;
    public function __invoke($a, $b)
    {
        return $a === $b;
    }

    public function getA()
    {
        return $this->a;
    }

    public function setA(string $name)
    {
        try
        {
            if(strlen($name) > 25)
                throw new Exception("Name is too long");
            else
                $this->a = $name;
        }
        catch(Exception $exception)
        {
           // var_dump($exception);
            echo "Everything was right\n" . $exception->getMessage();
        }

    }
}

$comp = new Compare();


$comp->setA("Bonjoursfhfjfhsfhshfsfjshfshfsjfshfhsfhshfshfsh
sfsfshjshfjshfshfhshsfhshfhfhshsfhfshfsjhfsjhfsjhs");

?>