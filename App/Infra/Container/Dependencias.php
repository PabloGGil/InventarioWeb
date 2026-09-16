<?php
namespace App\infra\Container;
use App\Infra\Container\Container;
use App\Infra\Base\Conexion;
use App\infra\Logger;
use App\Modelo\Repositorios\RepoEstado;
use App\Modelo\Servicios\ServicioEstado;
use PSpell\Config;

class Dependencias{
    private $_config;

    private $_configBD;
    private $_configLog;
    public function __construct($config) {
        $this->_config = $config;
        $this->_configBD = $config['base'];
        $this->_configLog = $config['log'];
    }
    public function faran(){
        $contenedor=Container::getInstance();
        // $config = require __DIR__ . '/../../App/Infra/Base/ConfigBase.php';

        // Registrar conexion BD

        $dsn = "pgsql:host={$this->_configBD['host']};port={$this->_configBD['port']};dbname={$this->_configBD['database']}";
        $contenedor->set('db', function () use ($dsn) {
                $conn=new \PDO($dsn, $this->_configBD['username'], $this->_configBD['password'], [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]);
                return $conn;
            });
        $contenedor->set(RepoEstado::class,function()use ($contenedor){
            $db=$contenedor->get('db');
            $re=new RepoEstado($db);
            return  $re;
        });
        $contenedor->set('logger',function(){
            $log=new Logger($this->_configLog['file'],$this->_configLog['path']);
            return $log;
        });

        $contenedor->set('servicioEstado',function() use ($contenedor){
            $repo=$contenedor->get(RepoEstado::class);
            $servicio=new ServicioEstado($repo);
            return  $servicio;
        });
    }

}