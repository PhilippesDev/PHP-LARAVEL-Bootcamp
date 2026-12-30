<?php

/* $number = range(1, 2e6);

print_r($number);

$t0 = microtime(true);
$mem0 = memory_get_peak_usage(true);

//echo 'Count: ' . $number . PHP_EOL;
echo 'Temps: ' . round(microtime(true) - $t0, 3) . 's' . PHP_EOL;
echo 'Pic RAM: ' . round(memory_get_peak_usage(true) / 1024 / 1024, 2) . ' Mo' . PHP_EOL;
 */

function generate_numbers(int $start , int $end) : Generator
{
   /*  for($i = $start ; $i <= $end; $i++)
        yield $i; */
        echo "Hello";
        yield $start;
        echo "World";
        yield $end;

        return true;

}

$c = generate_numbers(1, 3000000);

/* while($c->valid()){
    echo $c->current();
    $c->next();} */

/* foreach($c as $cc)
    {
        echo $cc . PHP_EOL;
    } */

echo $c->current();

$c->next();

echo $c->current();

$c->next();


echo $c->getReturn();
//echo round(memory_get_peak_usage(true) / 1024 / 1024, 2) ;