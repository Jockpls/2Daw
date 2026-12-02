<?php
require_once "Vehiculo.php";
require_once "Asegurable.php";

class DiasIncorrectosException extends Exception{} //Creo una excepción personalizada para los días incorrectos
class Turismo extends Vehiculo implements Asegurable { //Extends para clases e Implements para interfaces

    private bool $premium;

    public function __construct(string $matricula, float $precioDia, bool $premium) {
        parent::__construct($matricula, $precioDia); //Ya se hacen comprobaciones en la clase padre
        $this->premium = $premium;
    }
    public function calcularAlquiler(int $dias): float
    {
        if($dias <= 0){
            throw new DiasIncorrectosException("Cantidad de dias debe ser superior a 0");
        }
        if($this->premium === false) {
            return $this->precioDia * $dias;
        } else {
            return ($this->precioDia * $dias) * 1.20;
        }
    }

    public function calcularSeguro(int $dias): float
    {
        if($dias <= 0){
            throw new DiasIncorrectosException("Cantidad de dias debe ser superior a 0");
        }
        return 8 * $dias;
    }

    public function descripcion(): string{
        return "Matricula: " . self::getMatricula() . " - Turismo tipo: " . ($this->premium ? "Premium" : "Normal");
        //Mostramos con un operador ternario el tipo de vehículo, si es true, muestra premium, sino, muestra normal, si no, mostraría 1 o 0 y si es 0 no muestra nada
    }


}