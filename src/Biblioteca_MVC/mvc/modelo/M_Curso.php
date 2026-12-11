<?php
namespace mvc\modelo;

use datos\CatalogoCursos\CatalogoCursos;
use mvc\error\ErrorAplicacion;

class M_Curso implements Modelo {
    public function procesaPeticion(): mixed{
        $entrada = $_GET["id"] ?? null;
        if (!is_string($entrada)) {
            throw new ErrorAplicacion("Debes indicar un identificador entero positivo", 400);
        }
        $id = filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            throw new ErrorAplicacion("Debes indicar un identificador entero positivo", 400);
        }
        $catalogo = new CatalogoCursos();
        $curso = $catalogo ->buscarPorId($id);
        if($curso === null){
            throw new ErrorAplicacion("No existe el curso con ese id", 404);
        }
        return $curso;
    }
}