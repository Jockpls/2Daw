<?php
namespace mvc\vista;

use mvc\vista\Vista;

class V_Error extends Vista{
    public function generarSalida(mixed $datos = null): void
    {
        $this->inicioHtml('No se puede atender la peticion');
        echo '<p role="alert">' . $this->escapar($datos) . '</p>';
        echo '<p>Utiliza el enlace al catálogo para continuar</p>';
        $this->finHtml();
    }
}