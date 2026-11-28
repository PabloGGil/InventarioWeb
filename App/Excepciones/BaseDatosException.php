<?php
namespace App\Excepciones;
use App\Excepciones\AppException;

class BaseDatosException extends AppException{
    protected $httpStatus = 500;
    public function __construct(
                string $mensaje='', 
                array $contexto=[], 
                ?\Throwable $previo=null) {
        parent::__construct($mensaje, $contexto, $this->httpStatus, $previo);
    }
}