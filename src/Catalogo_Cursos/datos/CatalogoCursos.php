<?php
namespace datos;
class CatalogoCursos
{
    public function todos(){
        return [
            ['id'=> 1, 'titulo'=> 'HTML y CSS', 'nivel' => 'basico', 'horas'=> 20, 'plazas' => 15, 'inscritos'=> 12],
            ['id'=> 2, 'titulo'=> 'PHP desde cero', 'nivel' => 'basico', 'horas'=> 30, 'plazas' => 20, 'inscritos'=> 20],
            ['id'=> 3, 'titulo'=> 'POO en PHP', 'nivel' => 'intermedio', 'horas'=> 25, 'plazas' => 15, 'inscritos'=> 9],
            ['id'=> 4, 'titulo'=> 'MVC con PHP', 'nivel' => 'intermedio', 'horas'=> 20, 'plazas' => 12, 'inscritos'=> 12],
            ];
    }

    public function buscarPorId(int $id): ?array{
        foreach($this->todos() as $curso){
            if($curso['id'] == $id){
                return $curso;
            }
        }
        return null;
    }
}