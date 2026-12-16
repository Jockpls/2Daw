<?php
namespace mvc\modelo;

use mvc\error\ErrorAplicacion;
use mvc\modelo\Modelo;
use datos\CatalogoCursos;

class M_Cursos implements Modelo {
    public function procesarPeticion():mixed
    {
        $busqueda = $_GET['q'] ?? '';
        if(!is_string($busqueda)){
            throw new ErrorAplicacion('La busqueda debe ser un texto');
        }
        $busqueda = trim($busqueda);
        $catalogo = new CatalogoCursos();
        $cursos = [];
        foreach ($catalogo->todos() as $curso) {
            if ($busqueda === '' || stripos($curso['titulo'], $busqueda) !== false) {
                $cursos[] = $curso;
            }
        }
        return ['cursos' => $cursos, 'busqueda' => $busqueda];
    }
}