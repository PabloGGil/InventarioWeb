<?php
namespace App\infra\Container;
use App\Infra\Container\Container;
// use App\Infra\Base\Conexion;
use App\infra\Logger;
use App\Modelo\Repositorios\RepoEstado;
use App\Modelo\Repositorios\RepoTipoEquipo;
use App\Modelo\Servicios\ServicioEstado;
use App\Modelo\Servicios\ServicioTequipo;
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
        // Registrar conexion BD

        $dsn = "pgsql:host={$this->_configBD['host']};port={$this->_configBD['port']};dbname={$this->_configBD['database']}";
        $contenedor->set('db', function () use ($dsn) {
                $conn=new \PDO($dsn, $this->_configBD['username'], $this->_configBD['password'], [
                    \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                ]);
                return $conn;
            });
        // Registrar Repositorios
        // ----------Repo Estado-------------
        $contenedor->set(RepoEstado::class,function()use ($contenedor){
            $db=$contenedor->get('db');
            $re=new RepoEstado($db);
            return  $re;
        });
        
        // ----------Repo Tipo Equipo-------------

         $contenedor->set(RepoTipoEquipo::class,function()use ($contenedor){
            $db=$contenedor->get('db');
            $re=new RepoTipoEquipo($db);
            return  $re;
        });

        //Registrar Logger
        $contenedor->set('logger',function(){
            $log=new Logger($this->_configLog['file'],$this->_configLog['path']);
            return $log;
        });

        //Registrar Servicios
        // ----------Servicio Estado-------------
        $contenedor->set('servicioEstado',function() use ($contenedor){
            $repo=$contenedor->get(RepoEstado::class);
            $servicio=new ServicioEstado($repo);
            return  $servicio;
        });

        // ----------Servicio Tipo Equipo-------------
        $contenedor->set('servicioTequipo',function() use ($contenedor){
            $repo=$contenedor->get(RepoTipoEquipo::class);
            $servicio=new ServicioTequipo($repo);
            return  $servicio;
        });
    }

}