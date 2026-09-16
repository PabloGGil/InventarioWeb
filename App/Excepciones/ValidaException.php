<?php

namespace App\Excepciones;

class ValidaException extends BsnException{
    private array $_errores;
    public function __construct(array $errores) {
        $this->_errores = $errores;
        parent::__construct('Errores de validacion de datos',['errores'=>$errores],422);
    }
    public function getErrores(): array{
        return $this->_errores;
    }
}