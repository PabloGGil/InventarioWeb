<?php

namespace App\Excepciones;

// use Exception;
use \Exception;

/**
 * Excepción personalizada para errores de conexión a la Base de Datos.
 */
class AppException extends \Exception
{
    protected int $httpStatus=500;
    protected string $codigoNegocio='APP_ERROR';
    protected array $contexto=[];

    public function __construct(
                string $mensaje='', 
                array $contexto=[], 
                int $codigo=0, 
                ?\Throwable $previo=null) {
        parent::__construct($mensaje, $codigo, $previo);
        $this->contexto = $contexto;
    }

    public function getHttpStatus(): int { return $this->httpStatus; }
    public function getCodigoNegocio(): string { return $this->codigoNegocio; }
    public function getContexto(): array { return $this->contexto; }

    public function toArray(): array {
        return [
            'success' => false,
            'codigo'  => $this->codigoNegocio,
            'mensaje' => $this->getMessage(),
            'errores' => $this->contexto['errores'] ?? null,
        ];
    }
}