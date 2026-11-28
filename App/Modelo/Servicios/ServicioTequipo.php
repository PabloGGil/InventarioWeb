<?php
namespace App\Modelo\Servicios;
use App\Excepciones\NoEncontradoException;
use App\Excepciones\ValidaException;
use App\Modelo\Repositorios\RepoTipoEquipo;
use App\Infra\Container;
use App\Modelo\Entidades\TipoEquipo;
use Exception;

class ServicioTequipo{
    private RepoTipoEquipo $repoTequipo;

    public function __construct(RepoTipoEquipo $repo) {
        $this->repoTequipo = $repo;
    }
    
    public function ObtenerCatalogo(){
        
        $tEquipo=$this->repoTequipo->findAll();
        // if ($tEquipo===null) return null;

        return $tEquipo;
    }


    public function ObtenerTequipo(int $id){
        $tEquipo=$this->repoTequipo->findById($id);
        if(!$tEquipo===null){
            throw new NoEncontradoException('Tipo Equipo',$id);
        }
      
        return $tEquipo;
    } 

    
    public function RegistrarTequipo(array $data){
        if(empty($data['nombre'])){
             throw new ValidaException(["El campo 'nombre' es obligatorio"]);
        }
    
        $existe=$this->repoTequipo->BuscarPorNombre($data['nombre']);
        if ($existe) {
            throw new ValidaException(["Ya existe un registro con nombre ". $data['nombre']]);
        }
        $idTequipo=$this->repoTequipo->Agregar($data);
    
        return $idTequipo;
    } 

    public function DarDeBajaTequipo(int $id){
        $tEquipo=$this->repoTequipo->Eliminar($id);
        return $tEquipo;
    }

    public function ActualizarTequipo( array $data){
        $tEquipo=$this->repoTequipo->Actualizar($data);
    
        return $tEquipo;
    }
}
