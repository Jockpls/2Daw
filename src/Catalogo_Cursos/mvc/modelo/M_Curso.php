<?php
namespace mvc\modelo;

use mvc\error;
use mvc\modelo\Modelo;
use datos\CatalogoCursos;

class M_Curso implements Modelo{
    public function procesarPeticion(): mixed
    {
        $entrada = $_GET['id'] ?? null;
        if (!is_string($entrada)) {
            throw new ErrorAplicacion('Debes indicar un identificador entero positivo');
        }
        $id = filter_var($entrada, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if($id === false){
            throw new ErrorAplicacion('Debe ser un identificador entero positivo');
        }
        $catalogoCurso = new CatalogoCursos();
        $curso = $catalogoCurso->buscarPorId($id);
        if ($curso === null) {
            throw new ErrorAplicacion('No existe el curso');
        }
        return $curso;
    }
}