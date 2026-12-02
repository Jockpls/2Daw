<?php
require_once "Vehiculo.php";

class Furgoneta extends Vehiculo
{
    private int $capacidadCarga;

    public function __construct(string $matricula, float $precioDia , int $capacidadCarga){
        parent::__construct($matricula, $precioDia);
        if($capacidadCarga <= 0){
            throw new InvalidArgumentException("La capacidad de carga debe ser superior a 0"); //Comprobamos que la capacidad de carga no es 0
        }
        if($capacidadCarga > 1000){ //Solo si supera los 10 kg se introduce el extra
            $this->precioDia += 10;
        }
        $this->capacidadCarga = $capacidadCarga;

    }

    public function calcularAlquiler(int $dias): float{
        if($dias <= 0){
            throw new InvalidArgumentException("Los dias deben ser superiores a 0");
        }
        return $this->precioDia * $dias;
    }

    public function descripcion(): string{
        return "Matrícula: " . self::getMatricula() . " - Capacidad de carga: " . $this->capacidadCarga;
    }
}