<?php

namespace App\Excepciones;
use App\Excepciones\AppException;

class ValidaException extends AppException{
    protected int $httpStatus=422;
    protected string $codigoNegocio='ERROR_VALIDACION';

    public function __construct(array $errores,string $mensaje='Errores de validacion') {
        parent::__construct($mensaje, ['errores' => $errores], $this->httpStatus);;
    }

    public function getErrores(): array{ return $this->contexto['errores'];}
}
