<?php
namespace App\Bootstrap;
use App\Excepciones\AppException;

class ExceptionHandler {
    public function handle(\Throwable $e): void {
        // Log
        // $this->log($e);
        
        // Determinar código HTTP
        $code = $e instanceof AppException ? $e->getCode() : 500;
        if ($code < 400 || $code > 599) {
            $code = 500;
        }
        
        http_response_code($code);
        
        // Respuesta según entorno
        // if ($this->isDebug()) {
        //     $this->renderDebug($e, $code);
        // } else {
            $this->renderProduction($e, $code);
        // }
    }
    private function renderProduction(\Throwable $e, int $code): void {
        $messages = [
            400 => 'Solicitud inválida',
            401 => 'No autenticado',
            403 => 'Acceso denegado',
            404 => 'Recurso no encontrado',
            405 => 'Método no permitido',
            409 => 'Conflicto con el estado actual',
            422 => 'Datos inválidos',
            500 => 'Error interno del servidor',
            502 => 'Servicio externo no disponible',
            503 => 'Servicio temporalmente no disponible',
        ];
        
        $message = $messages[$code] ?? 'Error inesperado';
        
        // Si es una petición AJAX, devolver JSON
        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';


        // if ($this->isAjax()) {
            header('Content-Type: application/json');
            echo json_encode([
                'error' => true,
                'code' => $code,
                'message' => $message,
            ]);
            return;
    }


    private function isAjax(): bool {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}