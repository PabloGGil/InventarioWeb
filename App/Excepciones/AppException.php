<?php

namespace App\Excepciones;

use Exception;

/**
 * Excepción personalizada para errores de conexión a la Base de Datos.
 */
class AppException extends Exception 
{
    private array $_contexto;

    public function __construct(
                string $mensaje='', 
                array $contexto=[], 
                int $codigo=0, 
                ?\Throwable $previo=null) {
       parent::__construct($mensaje, $codigo, $previo);
        $this->_contexto = $contexto;
    }

    public function getContext(): array{
        return $this->_contexto;
    }
}