<?php

// Array
$technologies = ["PHP", 3.14, "Rust"];

// Object
class User {
    public string $name = "Philippe";
}

$user = new User();

// Callable
$operation = function () {
    return "Hello";
};

echo $operation();

// Iterable
function display(iterable $items): void {
    foreach ($items as $item) {
       // echo $item;
    }
}

if(function_exists('display'))
    //echo "true";

display($technologies);

$objet =(object) ['x' => 1, 'y' => $operation];

if(is_callable($objet->y))
    ($objet->y)();

?>