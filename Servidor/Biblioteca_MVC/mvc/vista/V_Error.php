<?php
namespace Biblioteca_MVC\mvc\vista;

class V_Error extends Vista {
    public function generaSalida(mixed $datos = null): void {
        $this->inicioHtml('No se puede atender la petición');
        echo '<p role="alert">' . $this->escapar($datos) . '</p>';
        echo '<p>Utiliza el enlace al catálogo para continuar.</p>';
        $this->finHtml();
    }
}
