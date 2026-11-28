<?php 

namespace App\Excepciones;

class NoEncontradoException extends AppException{
    protected int $httpStatus=404;
    protected string  $codigoNegocio='NO_ENCONTRADO';
    
    public function __construct(string $entidad, int|string $id) {
        parent::__construct("$entidad con id $id no se ha encontrado",
        ['entidad'=>$entidad, 'id'=>$id],
        $this->httpStatus);
        
    }
}