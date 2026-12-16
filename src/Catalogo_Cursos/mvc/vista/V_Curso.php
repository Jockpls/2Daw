<?php
namespace mvc\vista;

use mvc\vista\Vista;
class V_Curso extends Vista{
    public function generarSalida(mixed $datos = null): void{
        $this->inicioHtml($datos['titulo']);
        ?>
        <p><strong>Título:</strong> <?= $this->escapar($datos['titulo'])?></p>
        <p><strong>Nivel:</strong> <?= $this->escapar($datos['nivel'])?></p>
        <p><strong>Plazas:</strong> <?= $this->escapar($datos['plazas'])?></p>
        <p><strong>Inscritos:</strong> <?=$this->escapar($datos['inscritos']) ?></p>
        <?php
        $this->finHtml();
    }
}