<?php
namespace App\Modelo\Repositorios;

use App\Infra\Container\Container;
use App\Modelo\Entidades\Estados;



class RepoEstado extends RepoBase{
    protected string $tabla='schinv.estados';
   
    /**
     * Mapea una fila de la base de datos a la Entidad Estado.
     */
    protected function mapToEntity(array $data): Estados 
    {
        $estado = new Estados();
        $estado->setId($data['id']);
        $estado->setNombre($data['nombre']);
        $estado->setDescripcion($data['descripcion']);
        
        return $estado;
    }

    
    
}
