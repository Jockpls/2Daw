<?php
//define("CENTRO", [
//        __DIR__ ."/src/Academia",
//    __DIR__."/src/Biblioteca"]);

//spl_autoload_register(funcion anonima (clase -> es la ruta)){
    //prefijo para falsear el nombre de la carpeta en la que se aloja centros\usuarios\usuario
    //relative = substr clase
    //ruta = dir . 'src' . str_re`ñace('\\', '/
    //
//
//}

//Autoload tiene que estar en src si no da fallo


define("Centro\\", [ //Creamos una constante que guarda un array de dos rutas, tiene que ser el mismo que hemos puesto en los namespaces de las clases
    __DIR__ . "/src/Academia",
    __DIR__ . "/src/Biblioteca",
]);

spl_autoload_register(callback: function (string $clase): void { //Es una función que no devuelve nada
    $prefijo = 'Centro\\'; //Aquí asignamos el alias a una variable
    if (!str_starts_with($clase, $prefijo)) { //comprobamos que la clase empieza con alguno de los alias generados en las clases, si falla, no hace nada
        return;
    }
    $relativo = substr($clase, strlen($prefijo)); //Creamos el relative path quitando centro
    $ruta = __DIR__ . "/src/" . str_replace('\\', '/', $relativo) . ".php"; //Aquí establecemos la ruta correcta

    if(is_file($ruta)) { //Comprobamos que la ruta lleva a un fichero
        require_once $ruta; //La cargamos en memoria, tiene que ser con once porque si no da fallo
    }
});





