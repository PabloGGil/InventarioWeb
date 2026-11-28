<?php
namespace App\Modelo\Repositorios;
use App\Modelo\Entidades\TipoEquipo;

class RepoTipoEquipo extends RepoBase{
   protected string $tabla='schinv.tipo_equipo';
   protected string $primaryKey = 'id_tipo';
    
    /**
     * Mapea una fila de la base de datos a la Entidad tipo_Equipo.
     */
    protected function mapToEntity(array $data): TipoEquipo 
    {
        $producto = new TipoEquipo();
        $producto->setId($data['id_tipo']);
        $producto->setNombre($data['nombre']);
        if($data['descripcion']==null) $data['descripcion']="";
        $producto->setDescripcion($data['descripcion']);
        $producto->setEstado($data['estado']);
        
        return $producto;
    }

   
}