<?php
namespace App\Infra;

use App\Infra\Respuesta;
use App\Infra\Logger;
use App\Controladores\EstadoController;
use App\Controladores\UsuarioController;
use App\Controladores\TequipoController;
use App\Excepciones\AppException;
use App\Excepciones\ValidaException;
use App\Excepciones\NoEncontradoException;
use App\Excepciones\BaseDatosException;
use APP\Infra\Container\Container;


class Router{
    private $acciones;
    private $container;
    private $log;

    public function __construct() {
        $this->acciones = [
            'Estado'=>[
                'Listar'  => [EstadoController::class, 'Listar'],
                'Crear'   => [EstadoController::class, 'Crear'],
                'Eliminar'=> [EstadoController::class, 'Eliminar'],
                'Editar'  => [EstadoController::class, 'Actualizar'],
                'Detalle' => [EstadoController::class, 'Ver'],
            ],
            'Usuario'=>[
                'Listar'  => [UsuarioController::class, 'Listar'],
                'Crear'   => [UsuarioController::class, 'Crear'],
                'Eliminar'=> [UsuarioController::class, 'Eliminar'],
                'Editar'  => [UsuarioController::class, 'Actualizar'],
                'Detalle' => [UsuarioController::class, 'Ver'],
            ],
            'Tequipo'=>[
                'Listar'  => [TequipoController::class, 'Listar'],
                'Crear'   => [TequipoController::class, 'Crear'],
                'Eliminar'=> [TequipoController::class, 'Eliminar'],
                'Editar'  => [TequipoController::class, 'Actualizar'],
                'Detalle' => [TequipoController::class, 'Ver'],
            ],
        ];
        $this->log = new Logger();
    }

    public function Rutear(){
        $method = $_SERVER['REQUEST_METHOD'];

        $input  = file_get_contents('php://input');
        $this->log->info("Iniciando router--- " . $input);
        $params = !empty($input) ? json_decode($input, true, 512, JSON_UNESCAPED_UNICODE) : [];

        $modulo = $_GET['controlador'] ?? null;
        $accion = $_GET['accion'] ?? null;
        $id     = $_GET['id'] ?? null;

        if ($method == 'GET') {
            $params = $id;
        }

        if (!$accion || !$modulo || !isset($this->acciones[$modulo][$accion])) {
            $this->responder(404, [
                'success' => false,
                'codigo'  => 'NOT_FOUND',
                'mensaje' => 'Acción no encontrada',
            ]);
            $this->log->error("Acción no encontrada: {$modulo}/{$accion}");
            return;
        }

        [$class, $methodName] = $this->acciones[$modulo][$accion];

        try {
            $controller = new $class();
            $this->log->info("router--- direccionando a: {$modulo} ---> {$methodName}");
            $respuesta = call_user_func([$controller, $methodName], $params);

            // $this->responder(200, [
            //     'success'=>true,
            //     $respuesta,
                
            // ]);
            // echo json_encode($respuesta);
            // exit;
            $this->responder(200, [
                'success' => true,
                'codigo'  => 'OK',
                'mensaje' => 'OK',
                'data' => $respuesta,
            ]);

        } catch (AppException $e) {
          
            $this->log->error($e->getCodigoNegocio() .':'. $e->getMessage());
            $this->responder($e->getHttpStatus(), $e->toArray());

        } catch (\Throwable $e) {
            // 👈 Throwable atrapa Exception Y Error (TypeError, etc.)
            $this->log->error("Excepción no controlada: " . $e->getMessage(), [
                'archivo' => $e->getFile(),
                'linea'   => $e->getLine(),
                'trace'   => $e->getTraceAsString()
            ]);
            $this->responder(500, [
                'success' => false,
                'codigo'  => 'SERVER_ERROR',
                'mensaje' => 'Error interno del servidor',
            ]);
        }
    }

    /**
     * Emite la respuesta JSON con el código HTTP indicado.
     */
    private function responder(int $httpCode, $payload): void
    {
// var_dump($payload);
        http_response_code($httpCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);//, JSON_UNESCAPED_UNICODE);
        exit;
    }
}