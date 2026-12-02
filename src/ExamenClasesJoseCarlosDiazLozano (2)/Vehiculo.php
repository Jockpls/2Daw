<?php
declare(strict_types=1);

abstract class Vehiculo {
    private string $matricula;
    protected float $precioDia;

    public function __construct(string $matricula, float $precioDia) {
        $matricula = trim($matricula);
        if ($matricula === '' || $precioDia <= 0) {
            throw new InvalidArgumentException('Datos no validos');
        }
        $this->matricula = $matricula;
        $this->precioDia = $precioDia;
    }

    public function getMatricula(): string {
        return $this->matricula;
    }

    abstract public function calcularAlquiler(int $dias): float;

    final public function resumen(): string {
        return $this->matricula . ' - '
            . number_format($this->precioDia, 2, '.', '') . ' EUR/dia';
    }
}
