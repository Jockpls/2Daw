<?php
class PlazasAgotadasException extends RuntimeException {
}

class Reserva{
    private int $plazas;
    private string $estadoTemporal = "iniciada";
    public function __construct(int $plazas){
        if ($plazas <= 0){
            throw new Exception("Las plazas no pueden ser menor o igual a 0");
        } else {
            $this->plazas = $plazas;
        }
    }

    public function reservar (int $cantidad): void{
        if ($cantidad <= 0){
            throw new InvalidArgumentException("La cantidad no puede ser menor o igual a 0.");
        } else if ($cantidad > $this->plazas){
            throw new PlazasAgotadasException("Cantidad de plazas no disponible.");
        }
        $this->plazas -= $cantidad;
    }

    public function disponibles(): int{
        return $this->plazas;
    }

    public function estado(): string{
        return $this->estadoTemporal;
    }

    public function __serialize(): array{ //con serialize se convierte el objeto a string, permitiendo guardar el objeto
        echo "→ PHP llama a __serialize<br>"; //es serialize() quien llama a __serialize()
        return ['plazas' => $this->plazas, 'estado' => $this->estadoTemporal];
    }

    public function __unserialize(array $data): void{ //unserialize recupera el objeto y lo devuelve como valro mixed
        echo "→ PHP llama a __unserialize<br>"; //Unserialize recibe el objeto que recibe de __unserialize
        $this->plazas = $data['plazas']; // y rellena un objeto que php ha creado sin constructor
        $this->estadoTemporal = "restaurada";
    }

}
class ReservaLegada {
    private int $plazas;
    private string $estadoTemporal = "iniciada";
    public function __construct(int $plazas){
        if ($plazas <= 0){
            throw new Exception("Las plazas no pueden ser menor o igual a 0");
        } else {
            $this->plazas = $plazas;
        }
    }

    public function disponibles(): int{
        return $this->plazas;
    }

    public function estado(): string{
        return $this->estadoTemporal;
    }

    public function __sleep(): array{ //Si se encuentra __serialize en la clase la ignora ya que es un mecanismo antiguo
        echo "Ahora vamos con sleep<br>"; //Equivale al actual serialize
        return ['plazas', 'estadoTemporal'];
    }

    public function __wakeup(): void{ //equivale al actual unserialize
        echo "Ahora vamos con WAKEUUUUUUUUUUUUUP<br>"; //Cuando se ejecuta, las propiuedades ya están puestas tpor PHP
        $this -> estadoTemporal = "restaurada";

    }

}