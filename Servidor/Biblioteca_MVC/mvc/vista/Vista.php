<?php
namespace Biblioteca_MVC\mvc\vista;

abstract class Vista {
    abstract public function generaSalida(mixed $datos = null): void;

    protected function escapar(string $texto): string {
        return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    protected function inicioHtml(string $titulo): void {
        header('Content-Type: text/html; charset=UTF-8');
        ?>
        <!doctype html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title><?= $this->escapar($titulo) ?> | Biblioteca MVC</title>
            <link rel="stylesheet" href="estilos.css">
        </head>
        <body><main>
            <header><p>DWES · Ejemplo de PHP</p><h1>Biblioteca MVC</h1></header>
            <nav><a href="index.php?idp=libros">Ver catálogo completo</a></nav>
            <h2><?= $this->escapar($titulo) ?></h2>
        <?php
    }

    protected function finHtml(): void {
        echo '<footer>Catálogo de demostración · Datos ficticios</footer></main></body></html>';
    }
}
