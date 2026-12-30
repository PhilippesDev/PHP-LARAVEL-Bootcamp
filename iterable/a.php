<?php

// Array
$technologies = ["PHP", 3.14, "Rust"];

// Object
class User {
    public string $name = "Philippe";
}

echo get_debug_type($technologies[1]);

$user = new User();

// Callable
$operation = function () {
    return "Hello";
};

echo $operation();

// Iterable
function display(iterable $items): void {
    foreach ($items as $item) {
        echo $item;
    }
}

if(function_exists('display'))
    //echo "true";

display($technologies);

$objet =(object) ['x' => 1, 'y' => $operation];

if(is_callable($objet->y))
    ($objet->y)();


$data = json_decode('{"role":"admin","actif":true}');


var_dump($data);

//echo $data['role'];
//echo $data->role;



?>