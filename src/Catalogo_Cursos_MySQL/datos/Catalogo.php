<?php
namespace datos;

use PDO;

class Catalogo {
    private PDO $conexion;

    public function __construct($conexion) {
        $this->conexion = Conexion::crear();
    }

    public function todos(): array {
        $sql = "SELECT * FROM Catalogo ORDER BY id";
        //$sql = "SELECT id, titulo, nivel, horas, plazas, inscritos FROM Catalogo ORDER BY id";
        $consulta = $this->conexion->query($sql);
        $catalogos = [];
        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $catalogos[] = $this->convertirTipos($fila);
        }
        return $catalogos;
    }

    public function buscarPorId(int $id): ?array {
        $sql = "SELECT * FROM Catalogo WHERE id = $id";
        $consulta = $this->conexion->prepare($sql);

    }

    private function convertirTipos(array $fila): array {
        $fila['id'] = (int) $fila['id'];
        return $fila;
    }





}