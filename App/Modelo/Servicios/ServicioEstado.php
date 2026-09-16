<?php
namespace App\Modelo\Servicios;

use App\Excepciones\NoEncontradoException;
use App\Modelo\Repositorios\RepoEstado;
use App\Infra\Container;
use App\Modelo\Entidades\Estados;;
class ServicioEstado{
    private RepoEstado $repoEstado;

    public function __construct(RepoEstado $repo) {
        $this->repoEstado = $repo;
    }
    
    public function ObtenerCatalogo(){
        $estados=$this->repoEstado->findAll();
        if ($estados==null) return null;

        return $estados;
    }


    public function ObtenerEstado(int $id){
        $estado=$this->repoEstado->findById($id);
        if(!$estado){
            throw new NoEncontradoException('Estado',$id);
        }
        if ($estado==null) return null;
        return $estado;
    } 

    public function RegistrarEstado(array $data){

    } 
    public function DarDeBajaEstado(int $id){

    }
    public function ActualizarEstado(int $id, array $data){

    }
}
