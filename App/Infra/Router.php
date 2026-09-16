<?php
namespace App\Infra;

// require_once __DIR__ . '/../../vendor/autoload.php';
use App\Infra\Respuesta;
use App\Infra\Logger;
use App\Controladores\EstadoController;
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
                'Detalle'  => [EstadoController::class, 'Ver'],
            ],
            //  'Test'=>[
            //     'testdirecto' => [test::class, 'testdirecto'],
            //     'testClasebd' => [test::class, 'testClasebd'],
            //    // 'PlanesUsuario'  => [UsuarioController::class, 'getPlanes']
            // ],
        ];;
        // $this->container=Container::getInstance();
        // $this->log=$this->container->get('logger');
        $this->log=new Logger();
    }
    public function Rutear(){
        // $log=new Logger();
        $method = $_SERVER['REQUEST_METHOD'];

        $input = file_get_contents('php://input');
        $this->log->info("Iniciando router--- " .$input);
        $params = !empty($input) ? json_decode($input, true, 512, JSON_UNESCAPED_UNICODE) : [];

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); 

        $modulo = $_GET['controlador'] ?? null;
        $accion = $_GET['accion'] ?? null;
        $id=$_GET['id']?? null;
        if ($method == 'GET') {
            $params=$id;
        }
        // if (!$modulo || !$accion) {
        //     http_response_code(400);
        //     echo json_encode([
        //         "error" => "Faltan parámetros de ruteo",
        //         "recibido" => $_GET // Esto te ayudará a ver qué está llegando
                
        //     ]);
        //     $this->log->error("Faltan parámetros de ruteo");
        //     exit;
        // }else{exit;}

        if ($accion && $modulo && isset($this->acciones[$modulo][$accion])) {
            [$class, $method] = $this->acciones[$modulo][$accion];

            try {
                $controller = new $class();//$class();
                $this->log->info("router--- direccionando a:". $modulo ."--->". $method);
                $respuesta = call_user_func([$controller, $method ], $params);

                // Siempre devolvemos JSON
                // var_dump($respuesta);
                header('Content-Type: application/json; charset=utf-8');
                $x= json_encode($respuesta);
                echo $x;
                exit;
            } catch (\Exception $e) {
                    $respuesta = new Respuesta(false, null, "SERVER_ERROR", "Error interno del servidor");
                    echo json_encode($respuesta);
            } 
        }else {
            $respuesta = new Respuesta(false, null, "NOT_FOUND", "Acción no encontrada");
            $this->log->error("Acción no encontrada");
            echo json_encode($respuesta);
        }
    }
}
