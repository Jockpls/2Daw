<?php
require_once 'modelo.php';

try{
    $plazas1 = new Reserva(5);
    $plazas3 = new Reserva(-1);
    $plazas1->reservar(2);
    echo "<br>";
    echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
    echo "<br>";
    $plazas1->reservar(0);
    echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
    echo "<br>";
    $plazas1->reservar(4);
    echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
} catch (Exception $e) {
    echo $e->getMessage() . '<br>';
} finally {
    echo "<br>";
    $plazas1->reservar(2);
    echo "<br>";
    //echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
    //$plazas1->reservar(0);
    //echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
    //$plazas1->reservar(4);
    echo "Actualmente hay " . $plazas1->disponibles() . " plazas disponibles.";
    echo "<br>";
    echo "<br>";
    echo "El estado es: " . $plazas1->estado();
    echo "<br>";
    echo "<br>";
    echo $serializado = serialize($plazas1);
    echo "<br>";
    echo "<br>";
    $unserializado = unserialize($serializado, ['allowed_classes' => [Reserva::class]]);
    echo "Las plazas disponibles son: " . $unserializado->disponibles();
    echo "<br>";
    echo "El estado es: " . $unserializado->estado();
    $legada = new ReservaLegada(2000);
    echo "Las plazas disponibles son: " . $legada->disponibles();
    echo "<br>";
    echo "El estado es: " . $legada->estado();
    echo "<br>";
    echo $dormidinchi = serialize($legada);
    echo "<br>";
    $despertada = unserialize($dormidinchi, ['allowed_classes' => [ReservaLegada::class]]);
    echo '<br>';
    echo "Las plazas disponibles son: " . $despertada->disponibles();
    echo "<br>";
    echo "El estado es: " . $despertada->estado();


}