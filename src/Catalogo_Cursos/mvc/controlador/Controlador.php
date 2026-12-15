<?php
namespace mvc\controlador;

use mvc\error\ErrorAplicacion;
use mvc\vista\V_Error;
use mvc\modelo\M_Curso;
use mvc\modelo\M_Cursos;
use mvc\vista\V_Curso;
use mvc\vista\V_Cursos;

class Controlador {
    public function gestionarPeticion(): void {
        try {
            if(($_SERVER['REQUEST_METHOD'] ?? "GET") !== 'GET'){
                header('Allow: GET');
                throw new ErrorAplicacion("Solo se admite GET");
            }
            $peticion = $_GET['idp'] ?? 'cursos';
            if (!is_string($peticion)) {
                throw new ErrorAplicacion("La peticion debe ser un texto");
            }
            switch ($peticion) {
                case 'cursos':
                    $modelo = new M_Cursos();
                    $vista = new V_Cursos();
                    break;

                case 'curso':
                    $modelo = new M_Curso();
                    $vista = new V_Curso();
                    break;

                default:
                    throw new ErrorAplicacion("La página solicitada no existe");
            }
            $datos = $modelo->procesarPeticion();
        } catch ( ErrorAplicacion $e ) {
            http_response_code($e->getCode());
            $vista = new V_Error();
            $datos = $e->getMessage();
        } catch (\Throwable $e) {
            error_log((string) $e);
            http_response_code(500);
            $vista = new V_Error();
            $datos = 'Error interno del servidor';
        }
        $vista->generarSalida($datos);
    }
}