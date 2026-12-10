<?php
namespace datos\CatalogoBiblioteca;

// Fuente de datos de demostración. No guarda cambios entre peticiones.
class CatalogoBiblioteca {
    public function todos(): array {
        return [
            ['id' => 1, 'titulo' => 'PHP paso a paso', 'autor' => 'Ana Torres',
             'descripcion' => 'Una introducción a PHP con ejemplos de formularios.', 'disponible' => true],
            ['id' => 2, 'titulo' => 'Diseña tu primera web', 'autor' => 'Luis Vega',
             'descripcion' => 'HTML y CSS para empezar a crear páginas web.', 'disponible' => false],
            ['id' => 3, 'titulo' => 'Objetos y clases en PHP', 'autor' => 'Eva Martín',
             'descripcion' => 'Clases, herencia e interfaces con ejemplos sencillos.', 'disponible' => true],
            ['id' => 4, 'titulo' => 'Datos & consultas', 'autor' => 'Pablo Ruiz',
             'descripcion' => 'Primeros pasos con bases de datos y consultas SQL.', 'disponible' => true],
        ];
    }

    public function buscarPorId(int $id): ?array {
        foreach ($this->todos() as $libro) {
            if ($libro['id'] === $id) {
                return $libro;
            }
        }
        return null;
    }
}
