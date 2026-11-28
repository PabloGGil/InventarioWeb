<?php
namespace App\Controladores;

use App\Excepciones\NoEncontradoException;
use App\Infra\logger;
use App\Bootstrap\ExceptionHandler;;
use App\Infra\Respuesta;
use App\Modelo\Servicios\ServicioEstado;
use APP\Infra\Container\Container;

class UsuarioController{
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
        try{
        $ret = $this->servicioEstado->ObtenerCatalogo();
        $this->log->log("data ejercicio controller","INFO",$ret);
        if(!$ret->success){
            $this->log->error("No se pudo listar el Ejercicio.",$ret);
            $ret=new Respuesta(false, null, "DB_ERROR", "No se pudo listar el Ejercicio.");        
        } 
        
        return $ret;
        }catch(\Exception $e){
            $ret=new Respuesta(false, null, $e->getCode(), $e->getMessage());
        }
    }
    //Muestra un estado por ID
    public function Ver($id){
        
        try{
            $ret = $this->servicioEstado->ObtenerEstado(intval($id));
            $this->log->log("data Estado controller","INFO",$ret);
            if($ret==null){
                $this->log->error("No se pudo listar el estado.",$ret);    
            } 
            return $ret;
        }catch(NoEncontradoException $e){
            http_response_code($e->getCode());
            return [
                'error'=>$e->getMessage(),
            ];
        }
    }
   
    public function Crear(array $data){
    try{
            unset($data['id']);
            
            $rta=$this->servicioEstado->RegistrarEstado($data);
            return $rta;
    }catch(\Exception $e){
            // http_response_code(422);
            // return [
            //     'error'=>$e->getMessage(),
            // ];
            return new Respuesta(false, null, $e->getCode(), $e->getMessage());        
        }
        
    }

    public function Actualizar( array $data){
        try{
            $ret = $this->servicioEstado->ActualizarEstado($data);
            return $ret;
    }catch(\Exception $e){
            http_response_code(422);
            return [
                'error'=>$e->getMessage(),
            ];
        }
    }

    public function Eliminar( $id){
        $ret = $this->servicioEstado->DarDeBajaEstado($id);
        return $ret;
    }
    // //Listar Todos los usuarios
    // public function Index(){
    //    $usuario=new Usuario();
    //    $ret=$usuario->ListarTodos();
    //    if(!$ret->success){
    //         $ret=new Respuesta(false, null, "DB_ERROR", "Error en la lectura.");        
    //     }
    //     return $ret;
    // }

    // public function cambioPwd($dataUsuario){
    //      $usr=new Usuario();
 
    //     $ret=$usr->CambioPasswd(['passwd'=>$dataUsuario['password'],'usuario'=>$dataUsuario['usuario']]);
    //     if($ret->success){
    //         return $ret;
    //     }
    // }
    // public function Login($dataLogin){
    //     $usr=new Usuario();
 
    //     $ret=$usr->Login(['passwd'=>$dataLogin['password'],'usuario'=>$dataLogin['usuario']]);
    //     $_SESSION['rol']=isset($ret->data[0]['rol'])?$ret->data[0]['rol']:'anonimo';
    //     if($ret->data[0]['acceso'] ){
            
    //         $_SESSION['logueado']=true;
    //         $_SESSION['usuario']=$dataLogin['usuario'];
    //         $_SESSION['idusr']=$ret->data[0]['id'];
    //         $_SESSION['login_time'] = time();
        
    //     // Forzar escritura de sesión
    //         session_write_close();
    //         return ['loginOK'=>true, 'rol'=>$_SESSION['rol']];
    //     }else{
    //         $_SESSION['logueado']=false;
    //         return ['loginOK'=>false, 'rol'=>$_SESSION['rol']];
    //     }
    //     // return ['loginOK'=>false, 'rol'=>$ret->data['rol']];
    // }

    // // Verificar que el usuario no exista
    // public function ExisteUsuario($correo){
    //     $usr=new Usuario(); 
    //     // $data=[];
    //     $existe=$usr->getUsuarioCond(["correo"=>$correo]);

    //     if(count($existe->data)>0){
    //         // $data[]=false;
    //         return true;
    //     }
    //     else{
    //         // $data[]=true;
    //         return false;
    //     }
    // }
 
    // public function Crear($data){
    //     $usuario=new Usuario();
    //     // Verificar que el usuario no exista
    //     $existe=$this->ExisteUsuario($data['correo']);
    //     if($existe){
    //         return new Respuesta(false,null,"", "El usuario ya esta registrado");
    //     }
    //     $timestamp_unix = time();
    //     $data['fecharegistro'] = date('Y-m-d H:i:s', $timestamp_unix);
    //     $data['rol']='usuario';
    //     $ret = $usuario->Crear($data);
    //     return $ret;
    // }

    // public function Actualizar(array $data){
    //     $usuario=new Usuario();
    //     unset($data['edad']);
    //     $ret = $usuario->ActualizarUsuario($data);
    //     return $ret;
    // }

    // public function Eliminar($id){
    //    $usuario=new Usuario();
       
    //    $ret = $usuario->EliminarUsuario(['id'=>$id]);
    //    return $ret;
    // }

    // public function getPlanes($id_usuario){

    // }
}