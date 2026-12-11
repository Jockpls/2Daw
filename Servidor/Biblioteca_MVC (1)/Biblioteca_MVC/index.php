<?php
// Punto de entrada: activa la autocarga y entrega la petición al controlador.
require_once __DIR__ . '/autoload.php';

$controlador = new mvc\controlador\Controlador();
$controlador->gestionarPeticion();
