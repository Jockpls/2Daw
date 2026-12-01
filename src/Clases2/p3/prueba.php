<?php
//require de autoload
//use Centro/academafaìdfasdf as Alumno;
//a new Centro/academafaìdfasdf/Alumno
//b new Alumno->Aquí es donde salta autoload, al usar el alias es cuando salta el autoload
//c new lector
use Centro\Academia\Usuario as alumno; //Use recibe el Alias nombrado en el namespace
use  Centro\Biblioteca\Usuario as lector;
try{
    require "autoload.php"; //Aquí es donde se cargamos y ejecutamos el autoload
} catch(Exception $e){
    echo $e->getMessage();
}

$alumno = new alumno();
$alumno2 = new alumno();
$alumno3 = new alumno();

$lector = new lector();
$lector2 = new lector();
$lector3 = new lector();
$lector4 = new lector();

echo "Total de lectores: " . $lector->totalCreados();
echo '<br>';
echo '<br>';
echo "Total de alumnos: " . $alumno->totalCreados();