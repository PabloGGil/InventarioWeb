<?php
$path_cli=__DIR__.'/../';
include_once($path_cli."BaseDatos/Base.php");
include_once($path_cli."Sistema/Respuesta.php");
include_once($path_cli."Modelo/Planes.php");
include_once($path_cli."Sistema/logger.php");

class Rutina{
    private $tabla="plan_usuario";
    private $tipoBD;
    private $esquema;
    private $log;

    
    private $SELECT;

    public function __construct(){
        $this->log=new logger();
        $conf= CargaConfiguracion::getInstance('');
		$this->tipoBD=$conf->leeParametro("tipobd");
		$this->esquema=$conf->leeParametro("schema");
        if($this->tipoBD=="postgres"){
            $this->tabla=$this->esquema .".".$this->tabla;
        }
        $this->SELECT="SELECT * FROM {$this->tabla} ";
    }

    public function ListarTodos($idusr){
        try {
            $usr="";
            $base=new BD();
            if(isset($idusr))
                $usr="and us.id=". $idusr;
           
            $sql="SELECT pl.id, us.correo as usuario, ej.nombre, ej.grupo_muscular,repeticiones, series, comentarios, peso, fecha_inicio, fecha_fin 
                FROM plan_usuario pl, ejercicios ej , usuarios us
                WHERE pl.id_ejercicio=ej.id and us.id=pl.id_usuario " . $usr;
            // $resultado=$base->query("select * from joacosch.planes");
                $resultado=$base->query($sql);
                $this->log->log("sql ","INFO",$sql);
        
            return  $resultado;
        } catch (Exception $e) {
            $this->log->log("data planes ","MODELO_ERROR",$e->getMessage());
            return new Respuesta(false, null, "MODELO_ERROR", $e->getMessage());
        }
    }

    public function AsignarRutina( $dataRutina){
         try     
        {
            $linea=[];
            $base=new BD();  
            foreach($dataRutina['ejercicios'] as $column => $value ){
                $value['id_usuario']=$dataRutina['id_usuario'];
                $value['fecha_inicio']=$dataRutina['fecha_inicio'];
                $value['fecha_fin']=$dataRutina['fecha_fin'];
                // echo $column . " --- " .$value;
                $resultado=$base->Insert($this->tabla,$value);
            }
            return  new Respuesta(true,"","","");
            // return  $resultado;
        } catch (Exception $e) {
            return new Respuesta(false, null, "DB_ERROR", $e->getMessage());
        }
    }

    public function EliminarAsignacion($id_usuario, $idRutina){

    }

    public function getRutinaPorUsuario($id_usuario){

    }
    public function getUsuariosPorRutina($idRutina){

    }
    
}

// echo date("d/m/Y");