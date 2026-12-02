<?php
require_once 'Registro.php';

try{
    $r1 = Registro::crear(); //callStatic
    $r1->tema = "microbiota";
    $r1->idioma = "Español";

    $r2 = Registro::crear();
    $r2->tema = "  Gondolas    ";
    $r2->idioma = "    ";

} catch(Exception $e){
    echo $e->getMessage() . "<br>";
}
echo "El tema es " . $r1->tema; //call
echo "<br>";
echo "El idioma es " . $r1->idioma;
echo "<br>";
echo "Invocar idioma (__invoke): " . $r1('idioma') . "<br>";
echo "A Json" . $r1->__toString();
echo "<br>";
echo "Volcado (__debugInfo): <br>";
var_dump($r1); //debuginfo
echo "<br>";
echo "<br>";
echo "¿Está asignada? " . $r1->__isset("tema") . " - 1 es true, nada es false.";
echo "<br>";
echo "<br>";
echo "Pues la borro. " . $r1->__unset("tema");
echo "<br>";
echo "<br>";
echo "¿Está asignada aun? " . $r1->__isset("tema") . " - 1 es true, nada es false.";

$varObj = var_export($r1, true); //Aquí ya se implementa __set_state

$fichero = __DIR__ . "/registro_exportado.php";
file_put_contents($fichero, $varObj);
echo "<br>";
echo "<br>";
$recuperado = require "registro_exportado.php";
//unlink("fichero_recuperado.php"); -> borra un fichero
echo $recuperado;