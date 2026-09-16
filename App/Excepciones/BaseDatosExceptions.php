<?php
namespace App\Excepciones;

class BaseDatosException extends AppException{
    public function __construct(
                string $mensaje='', 
                array $contexto=[], 
                ?\Throwable $previo=null) {
        parent::__construct($mensaje, $contexto, 500, $previo);
    }
}