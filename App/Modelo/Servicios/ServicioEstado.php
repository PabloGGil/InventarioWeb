<?php
namespace App\Modelo\Servicios;

// use App\Excepciones\BaseDatosException;
use App\Excepciones\NoEncontradoException;
use App\Excepciones\ValidaException;
use App\Modelo\Repositorios\RepoEstado;
use App\Infra\Container;
use App\Modelo\Entidades\Estados;
use Exception;

class ServicioEstado{
    private RepoEstado $repoEstado;

    public function __construct(RepoEstado $repo) {
        $this->repoEstado = $repo;
    }
    
    public function ObtenerCatalogo(){
        
        $estados=$this->repoEstado->findAll();
        if ($estados===null) return null;

        return $estados;
    }


    public function ObtenerEstado(int $id){
        $estado=$this->repoEstado->findById($id);
        if(!$estado===null){
            throw new NoEncontradoException('Estado',$id);
        }
      
        return $estado;
    } 

    
    public function RegistrarEstado(array $data){
        if(empty($data['nombre'])){
             throw new ValidaException(["El campo 'nombre' es obligatorio"]);
        }
    
        $existe=$this->repoEstado->BuscarPorNombre($data['nombre']);
        if ($existe) {
            throw new ValidaException(["Ya existe un registro con nombre ". $data['nombre']]);
        }
        $idEstado=$this->repoEstado->Agregar($data);
    
        return $idEstado;
    } 

    public function DarDeBajaEstado(int $id){
        $estado=$this->repoEstado->Eliminar($id);
        return $estado;
    }
    public function ActualizarEstado( array $data){
        $estado=$this->repoEstado->Actualizar($data);
    
        return $estado;
    }
}
