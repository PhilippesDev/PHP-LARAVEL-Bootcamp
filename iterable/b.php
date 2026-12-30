<?php

$file = file('doc.txt');

$file1 = file_get_contents('doc.txt');

var_dump($file1);

echo $file[0];

function extractfile() : Generator
{
    $file = fopen('doc.txt', 'r');

    try
    {
        while(($ligne = fgets($file)) !== false)
            yield $ligne;
    }
    catch(Exception $ex)
    {
        echo " Une erreur est survenu " . $ex->getMessage();
    }
    finally
    {
        fclose($file);
    }
}

$contenu = extractfile();

foreach($contenu as $c)
    echo $c;

?>