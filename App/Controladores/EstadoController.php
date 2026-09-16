<?php
// $path_cli=__DIR__.'/../';
// include_once($path_cli."Sistema/Respuesta.php");
// include_once($path_cli."Modelo/Ejercicios.php");
// include_once($path_cli."Sistema/logger.php");
namespace App\Controladores;
use App\Infra\logger;
use App\Infra\Respuesta;
use App\Modelo\Servicios\ServicioEstado;
use APP\Infra\Container\Container;

class EstadoController{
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
        // $container=Container::getInstance();
        $servEstado=
        $ret = $this->servicioEstado->ObtenerCatalogo();
        $this->log->log("data ejercicio controller","INFO",$ret);
        if(!$ret->success){
            $this->log->error("No se pudo listar el Ejercicio.",$ret);
            $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo listar el Ejercicio.");        
        } 
        // $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo guardar el Ejercicio.");
        return $ret;
    }
    //Muestra un estado por ID
    public function Ver($id){
        // $servEstado=$this->container->get('servicioEstado');
        $ret = $this->servicioEstado->ObtenerEstado(intval($id));
        $this->log->log("data Estado controller","INFO",$ret);
        if($ret==null){
            $this->log->error("No se pudo listar el estado.",$ret);
            $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo listar el Ejercicio.");        
        } 
        // $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo guardar el Ejercicio.");
        return $ret;

    }

   
    public function Crear(array $data){
        $this->servicioEstado->RegistrarEstado($data);
    // $ejercicio=new Ejercicios();
        // unset($data['q']);
        // $ret = $ejercicio->Crear($data);
        // return $ret;
    }

    public function Actualizar( array $data){
        // $ejercicio=new Ejercicios();
        // unset($data['q']);
        // $ret = $ejercicio->Actualizar($data);
        // return $ret;
    }

    public function Eliminar( $id){
        // $ejercicio=new Ejercicios();
       
        // $ret = $ejercicio->Eliminar(['id'=>$id]);
        // return $ret;
    }

   
}