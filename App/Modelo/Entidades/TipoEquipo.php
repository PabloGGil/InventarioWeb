<?php
namespace App\Modelo\Entidades;
use App\Modelo\Entidades;
class TipoEquipo{
    private int $idTipo;
    private string $nombre;
    private string $descripcion;
    private Estados $estado;

    //--- Getters -----
    public function getId() :int{
        return $this->idTipo;
    }
    public function getNombre() :string{
        return $this->nombre;
    }
    public function getDescripcion() :string{
        return $this->descripcion;
    }
    public function getEstado() :Estados{
        return $this->estado;
    }

    //--- Setters -----
    public function setId(int $id) :void{
        $this->idTipo=$id;
    }
    public function setNombre(string $nombre) :void{
        $this->nombre=$nombre;
    }
    public function setDescripcion(string $descripcion) :void{
        $this->descripcion=$descripcion;
    }
     public function setEstado(Estados $estado) :void{
        $this->estado=$estado;
    }


}