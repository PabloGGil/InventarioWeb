<?php 

namespace App\Excepciones;

class NoEncontradoException extends BsnException{
    
    public function __construct(string $entidad, int|string $id) {
        parent::__construct("$entidad con id $id no se ha encontrado",
        ['entidad'=>$entidad, 'id'=>$id],
        404);
        
    }
}