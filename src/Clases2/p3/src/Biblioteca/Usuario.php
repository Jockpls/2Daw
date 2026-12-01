<?php

namespace Centro\Biblioteca;

class Usuario
{
    public readonly string $nombre;
    public const ROL = "lector";
    private static int $contador = 0;

    public function __construct(string $nombre = "Joseca")
    {
        $this->nombre = $nombre;
        self::$contador++;
    }

    public static function totalCreados(): int
    {
        return Usuario::$contador;
    }
}