<?php
namespace App\Modelo\Repositorios;
use App\Modelo\Entidade\TipoEquipo;
class RepoTipoEquipo extends RepoBase{
   protected string $tabla='tipo_equipo';
   protected string $primaryKey = 'id_tipo';
    
    /**
     * Mapea una fila de la base de datos a la Entidad tipo_Equipo.
     */
    protected function mapToEntity(array $data): TipoEquipo 
    {
        $producto = new TipoEquipo();
        $producto->setId($data['idTipo']);
        $producto->setNombre($data['nombre']);
        $producto->setDescripcion($data['descripcion']);
        $producto->setEstado($data['estado']);
        
        return $producto;
    }
}