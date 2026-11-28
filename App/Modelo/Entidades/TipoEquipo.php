<?php
namespace App\Modelo\Entidades;
use App\Modelo\Entidades;
use JsonSerializable;

class TipoEquipo implements JsonSerializable{
    private int $idTipo;
    private string $nombre;
    private string $descripcion;
    // private Estados $estado;
    private int $estado;
 public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->idTipo,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
        ];
    }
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
    public function getEstado() :int{
        return $this->estado;
    }

    //--- Setters -----
    public function setId(int $id) :void{
        $this->idTipo=$id;
    }
    public function setNombre(string $nombre) :void{
        $this->nombre=$nombre;
    }
    public function setDescripcion(string $descripcion="") :void{
        $this->descripcion= $descripcion==null ? "":$descripcion;
    }
    //  public function setEstado(Estados $estado) :void{
    //     $this->estado=$estado;
    // }
    public function setEstado(int $estado) :void{
        $this->estado=$estado;
    }


}