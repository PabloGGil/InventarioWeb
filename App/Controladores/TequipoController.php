<?php

namespace App\Controladores;

use App\Excepciones\NoEncontradoException;
use App\Infra\logger;
use App\Bootstrap\ExceptionHandler;;
use App\Infra\Respuesta;
use App\Modelo\Servicios\servicioTequipo;
use APP\Infra\Container\Container;
use Exception;

class TequipoController {
    private $log;
    private $container;
    private $servicioTequipo;

    public function __construct() {
        // $this->log = new Logger();
        // echo "ctor estadoController";
        $this->container=Container::getInstance();
        $this->servicioTequipo=$this->container->get('servicioTequipo');
        $this->log=$this->container->get('logger');
    }
    //Listar Todos los ejercicios
    public function Listar(){
        $ret = $this->servicioTequipo->ObtenerCatalogo();
        return $ret;
    }
    //Muestra un Tipo de equipo por ID
    public function Ver($id){
        
        //  try {
            $ret = $this->servicioTequipo->ObtenerTequipo(intval($id));
            $this->log->log("data estado controller", "INFO", $ret);

            return $ret;
    }
   
    public function Crear(array $data){
            unset($data['id']);
            
            $rta=$this->servicioTequipo->RegistrarTequipo($data);
            return $rta;
    }

    public function Actualizar( array $data){
            $ret = $this->servicioTequipo->ActualizarTequipo($data);
            return $ret;
    }

    public function Eliminar( $id){
        $ret = $this->servicioTequipo->DarDeBajaTequipo($id);
        return $ret;
    }

   
}