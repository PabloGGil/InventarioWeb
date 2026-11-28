<?php

namespace App\Controladores;

use App\Excepciones\NoEncontradoException;
use App\Infra\logger;
use App\Bootstrap\ExceptionHandler;;
use App\Infra\Respuesta;
use App\Modelo\Servicios\ServicioEstado;
use APP\Infra\Container\Container;
use Exception;

class EstadoController {
    private $log;
    private $container;
    private $servicioEstado;

    public function __construct() {
        // $this->log = new Logger();
        // echo "ctor estadoController";
        $this->container=Container::getInstance();
        $this->servicioEstado=$this->container->get('servicioEstado');
        $this->log=$this->container->get('logger');
    }
    //Listar Todos los ejercicios
    public function Listar(){
        // try{
        $ret = $this->servicioEstado->ObtenerCatalogo();
        // $this->log->log("data estado controller","INFO",$ret);
        // if(!$ret->success){
        //     $this->log->error("No se pudo listar el Ejercicio.",$ret);
        //     $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo listar el estado.");        
        // } 
        
        return $ret;
        // }catch(\Exception $e){
        //     $ret=new Respuesta(false, null, $e->getCode(), $e->getMessage());
        // }
    }
    //Muestra un estado por ID
    public function Ver($id){
        
        //  try {
            $ret = $this->servicioEstado->ObtenerTequipo(intval($id));
            $this->log->log("data estado controller", "INFO", $ret);

            // return new Respuesta(true, $ret, "OK", "Estado obtenido.");
            return $ret;

        // } catch (NoEncontradoException $e) {
        //     // 👇 Dejamos subir al Router (él mapea a 404)
        //     throw $e;
        // } catch (\Throwable $e) {
        //     $this->log->error("Error en Ver: " . $e->getMessage());
        //     throw $e;
        // }
    }
   
    public function Crear(array $data){
    // try{
            unset($data['id']);
            
            $rta=$this->servicioEstado->RegistrarTequipo($data);
            return $rta;
   
        
    }

    public function Actualizar( array $data){
        // try{
            $ret = $this->servicioEstado->ActualizarTequipo($data);
            return $ret;

    }

    public function Eliminar( $id){
        $ret = $this->servicioEstado->DarDeBajaTequipo($id);
        return $ret;
    }

   
}