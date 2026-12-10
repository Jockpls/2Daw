<?php
namespace mvc\modelo;

use datos\CatalogoBiblioteca\CatalogoBiblioteca;
use mvc\error\ErrorAplicacion;

class M_Libros implements Modelo {
    public function procesaPeticion(): mixed {
        $busqueda = $_GET['q'] ?? '';
        if (!is_string($busqueda)) {
            throw new ErrorAplicacion('La búsqueda debe ser un texto.', 400);
        }
        $busqueda = trim($busqueda);
        $catalogo = new CatalogoBiblioteca();
        $libros = [];
        foreach ($catalogo->todos() as $libro) {
            // Búsqueda sencilla por título; no distingue mayúsculas ASCII.
            if ($busqueda === '' || stripos($libro['titulo'], $busqueda) !== false) {
                $libros[] = $libro;
            }
        }
        // El modelo devuelve datos, nunca HTML.
        return ['libros' => $libros, 'busqueda' => $busqueda];
    }
}
