<?php
namespace datos\CatalogoCursos;

class CatalogoCursos
{
    public function todos():array{
        return [
            ["id"=>1, "titulo"=>"Html y CSS", "nivel"=>"basico", "horas"=>20, "plazas"=>15, "Inscritos"=>12],
            ["id"=>2, "titulo"=>"PHP desde cero", "nivel"=>"basico", "horas"=>30, "plazas"=>20, "Inscritos"=>20],
            ["id"=>3, "titulo"=>"POO en PHP", "nivel"=>"intermedio", "horas"=>25, "plazas"=>15, "Inscritos"=>9],
            ["id"=>4, "titulo"=>"MVC con PHP", "nivel"=>"intermedio", "horas"=>20, "plazas"=>12, "Inscritos"=>12],
        ];
    }

    public function buscarPorId(int $Id): ?array
    {
        foreach($this->todos() as $curso){
            if($curso["id"] === $Id){
                return $curso;
            }
        }
        return null;
    }
}
