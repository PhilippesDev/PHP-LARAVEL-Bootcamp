<?php

enum Statuscode: int
{
    case statusone = 1;
    case statustwo = 2;

    public function showinstance() : string
    {
        return match($this)
        {
            self::statusone => "Statut 1",
            self::statustwo => "Statut 2"
        };
    }

    public function showcolor() : Color
    {
        return match($this)
        {
            self::statusone => Color::Red,
            self::statustwo => Color::Green
        };
    }
}

enum Color : string
{
    case Red = 'rouge';
    case Green = 'vert';
}

$c = Statuscode::statusone;
echo $c->name;
echo $c->value;

echo get_class($c);

echo $c instanceof Statuscode;

echo Statuscode::statusone->name;

echo PHP_EOL;

echo Statuscode::from(2)->showinstance();
echo Statuscode::from(2)->showcolor()->value;

echo PHP_EOL;

echo Statuscode::from(1)->showinstance();
echo Statuscode::from(1)->showcolor()->value;



?>