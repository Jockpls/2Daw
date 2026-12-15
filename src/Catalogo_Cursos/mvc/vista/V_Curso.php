<?php
namespace mvc\vista;

use mvc\vista\Vista;
class V_Curso extends Vista{
    public function generarSalida(mixed $datos = null): void{
        $this->inicioHtml($datos['titulo']);
        ?>
        <p><strong>Plazas:</strong> <?= $this->escapar($datos['plazas'])?></p>
        <p><?=$this->escapar($datos['nivel']) ?></p>
        <?php
        $this->finHtml();
    }
}