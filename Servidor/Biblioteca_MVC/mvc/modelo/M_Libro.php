<?php
namespace Biblioteca_MVC\mvc\modelo;

use Biblioteca_MVC\datos\Catalogo;
use Biblioteca_MVC\mvc\error\ErrorAplicacion;

class M_Libro implements Modelo {
    public function procesaPeticion(): mixed {
        $entrada = $_GET['id'] ?? null;
        if (!is_string($entrada)) {
            throw new ErrorAplicacion('Debes indicar un identificador entero positivo.', 400);
        }
        $id = filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            throw new ErrorAplicacion('El identificador debe ser un entero positivo.', 400);
        }
        $catalogo = new Catalogo();
        $libro = $catalogo->buscarPorId($id);
        if ($libro === null) {
            throw new ErrorAplicacion('No existe un libro con ese identificador.', 404);
        }
        return $libro;
    }
}
