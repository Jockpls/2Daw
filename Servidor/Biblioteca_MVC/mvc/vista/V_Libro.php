<?php
namespace Biblioteca_MVC\mvc\vista;

class V_Libro extends Vista {
    public function generaSalida(mixed $datos = null): void {
        $this->inicioHtml($datos['titulo']);
        ?>
        <p><strong>Autor:</strong> <?= $this->escapar($datos['autor']) ?></p>
        <p><?= $this->escapar($datos['descripcion']) ?></p>
        <p><strong>Estado:</strong> <?= $datos['disponible'] ? 'Disponible' : 'Prestado' ?></p>
        <?php
        $this->finHtml();
    }
}
