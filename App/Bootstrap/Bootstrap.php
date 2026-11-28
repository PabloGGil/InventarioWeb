<?php
namespace App\Bootstrap;

use App\Infra\Base\Conexion ;  
// use App\Infraestructura\Container\Container;
use App\Modelo\Repositorios\RepoEstado;
use App\Infra\Container\Container;
use App\infra\Container\Dependencias;
use App\Modelo\Servicios\ServicioEstado;
use App\Bootstrap\ExceptionHandler;

class Bootstrap {
    // private static array $services = [];
    // public string $dsn;
    public $servicioConexion;

    public static function init(): void {
    // $servicioConexion = new Conexion($config);
    // $contenedor=Container::getInstance();
    $config = require __DIR__ . '/../../App/Config/Config.php';
    // $configBase=$config['base'];
    // Registrar conexion BD
    $exceptionHandler = new ExceptionHandler();
    set_exception_handler([$exceptionHandler, 'handle']);
    $dep= new Dependencias($config);
    $dep->faran();
    // $dsn = "pgsql:host={$configBase['host']};port={$configBase['port']};dbname={$configBase['database']}";


    }
    
    public static function get(string $id) {
        return self::$services[$id] ?? null;
    }
}

