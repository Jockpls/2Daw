<?php
declare(strict_types=1);

interface Asegurable {
    public function calcularSeguro(int $dias): float;
}
