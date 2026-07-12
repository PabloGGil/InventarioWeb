<?php
$path_cli=__DIR__.'/../';
include_once($path_cli."Sistema/Respuesta.php");
include_once($path_cli."Modelo/Rutina.php");
include_once($path_cli."Sistema/logger.php");

class RutinaController{
    private $log;
    
    public function __construct() {
        $this->log = new Logger();
    }
    public function Index($sanfa){
        $rutina=new Rutina();
        $ret = $rutina->ListarTodos($sanfa);
        $this->log->log("data ejercicio controller","INFO",$ret);
        if(!$ret->success){
            $this->log->error("No se pudo listar la tabla de asignacion de planes.",$ret);
            $ret=new Respuesta(false, null, "CONTROLLER_ERROR", "No se pudo listar la tabla de asignacion de planes.");        
        } 
        // $ret=new Respuesta(false, null, "CONTROLLER_ERROR", "No se pudo listar la tabla de asignacion de planes.");
        return $ret;
    }

    public function Mostrar($id){

    }

    public function Crear($request){
        
        if(!isset($request['fecha_inicio'])){
             $request['fecha_inicio']=date("Y-m-d");
        }
        if(!isset($request ['fecha_fin'])){
            $request ['fecha_fin']=date("Y-m-d");
        } 
        $modelo=new Rutina();
        $rta=$modelo->AsignarRutina($request);
        if(!$rta->success){
            return new Respuesta(false, null, "ERR_CONTROLLER", "No se pudo crear la asignacion de rutina");        
        }
        return new Respuesta(true,null,$rta->errorCode,$rta->errorMessage);
    }

    public function Actualizar($id, $request){

    }

    public function Eliminar($id){

    }

    public function getPlanes($id_usuario){

    }
}