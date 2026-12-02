<?php
declare(strict_types=1);
/*
José Carlos Díaz Lozano
2ºDaw 2/12/2026
*/


// 1. Carga los ficheros necesarios.
//No hace falta importar Asegurable.php ni Vehiculo.php porque ya son importadas por las clases que hemos importado.
require_once "Turismo.php"; //Se usa require_once para evitar conflictos de memoria en caso de llamarlo más veces en otros ficheros.
require_once "Furgoneta.php";

// 2. Define las dos funciones solicitadas en el enunciado.
function precioAlquiler(Vehiculo $vehiculo, int $dias): float { //En función de la clase de vehículo podemos llamar a cada metodo propio
    return $vehiculo->calcularAlquiler($dias);
}
function precioSeguro(Asegurable $vehiculo, int $dias): float{ //Ya se comprueba en el constructor que el objeto implementa la interfaz Asegurable
    return $vehiculo->calcularSeguro($dias);
}

// 3. Crea los tres vehiculos con los datos proporcionados.
$turismoNormal = new Turismo("1111AAA", 50, false);
$turismoPremium = new Turismo("2222BBB", 50, true);
$furgoneta = new Furgoneta("3333CCC", 60, 1500);
$furgonetaBarata = new Furgoneta("4444CCC", 60, 1000); //Para comprobar que no se aplica el extra

// 4. Recorre el array: descripcion, resumen y alquiler de 3 dias.
$items = [$turismoNormal, $turismoPremium, $furgoneta, $furgonetaBarata];

foreach ($items as $item) {
    echo $item->descripcion() . "<br>";
    echo $item->resumen() . "<br>";
    echo precioAlquiler($item,3) . "€<br><br>";
}

// 5. Calcula el seguro de los dos turismos mediante la funcion.
echo "Precio del seguro del turismo normal<br>";
echo precioSeguro($turismoNormal, 3);
echo "<br>";
echo "<br>";
echo "Precio del seguro del turismo premium<br>";
echo precioSeguro($turismoPremium, 3);
echo "<br>";
echo "<br>";
// 6. Prueba un alquiler con 0 dias y captura la excepcion.
try {
    precioAlquiler($turismoNormal, 0);
} catch (Exception $ex) {
    echo $ex->getMessage();
}
echo "<br>";
try {
    $furgoNegativa = new Furgoneta("4444CCC", 60, -1500); //Para comprobar cargas negativas
} catch (Exception $exception) {
    echo $exception->getMessage();
} finally { //Bloque finally para seguir ejecutando el script una vez que se hayan capturado las excepciones.
// 7. Muestra: Fin de las pruebas.
    echo "<br>";
    echo "Fin de las pruebas";
}
