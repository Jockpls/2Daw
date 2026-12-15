<?php
namespace Biblioteca_MVC\mvc\controlador;

use Biblioteca_MVC\mvc\error\ErrorAplicacion;
use Biblioteca_MVC\mvc\modelo\M_Libro;
use Biblioteca_MVC\mvc\modelo\M_Libros;
use Biblioteca_MVC\mvc\vista\V_Error;
use Biblioteca_MVC\mvc\vista\V_Libro;
use Biblioteca_MVC\mvc\vista\V_Libros;

class Cerontrolador {
    public function gestionarPeticion(): void {
        try {
            // Esta aplicación solo consulta datos: admite peticiones GET.
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
                header('Allow: GET');
                throw new ErrorAplicacion('Esta aplicación solo admite el método GET.', 405);
            }
            $peticion = $_GET['idp'] ?? 'libros';
            if (!is_string($peticion)) {
                throw new ErrorAplicacion('La petición debe ser un texto.', 400);
            }
            // Lista explícita de acciones: el usuario no elige archivos o clases arbitrarios.
            switch ($peticion) {
                case 'libros':
                    $modelo = new M_Libros();
                    $vista = new V_Libros();
                    break;
                case 'libro':
                    $modelo = new M_Libro();
                    $vista = new V_Libro();
                    break;
                default:
                    throw new ErrorAplicacion('La página solicitada no existe.', 404);
            }
            $datos = $modelo->procesaPeticion();
        } catch (ErrorAplicacion $e) {
            http_response_code($e->getCode());
            $vista = new V_Error();
            $datos = $e->getMessage();
        } catch (\Throwable $e) {
            // Detalles técnicos en el registro del servidor, no en la página.
            error_log((string) $e);
            http_response_code(500);
            $vista = new V_Error();
            $datos = 'Se ha producido un error interno.';
        }
        // Se genera HTML una sola vez, después de preparar datos y estado HTTP.
        $vista->generaSalida($datos);
    }
}
