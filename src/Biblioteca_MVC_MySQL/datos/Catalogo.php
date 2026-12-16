<?php
namespace datos;

use PDO;

// El contrato se mantiene: los modelos siguen recibiendo arrays de libros.
class Catalogo {
    private PDO $conexion;

    public function __construct() {
        $this->conexion = Conexion::crear();
    }

    public function todos(): array {
        $sql = 'SELECT id, titulo, autor, descripcion, disponible FROM libros ORDER BY id';
        $consulta = $this->conexion->query($sql);
        $libros = [];
        foreach ($consulta->fetchAll() as $fila) {
            $libros[] = $this->convertirTipos($fila);
        }
        return $libros;
    }

    public function buscarPorId(int $id): ?array {
        // El identificador se envía como dato, separado del texto SQL.
        $sql = 'SELECT id, titulo, autor, descripcion, disponible FROM libros WHERE id = :id';
        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id, PDO::PARAM_INT);
        $consulta->execute();
        $fila = $consulta->fetch();
        return $fila === false ? null : $this->convertirTipos($fila);
    }

    private function convertirTipos(array $fila): array {
        // MySQL almacena disponible como 0/1; las vistas reciben un booleano.
        $fila['id'] = (int) $fila['id'];
        $fila['disponible'] = (bool) $fila['disponible'];
        return $fila;
    }
}
