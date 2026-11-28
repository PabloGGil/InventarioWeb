<?php
namespace App\Infra;

class Respuesta {
    // public bool $success;
    // public mixed $data=[];
    // public int $code;
    // public ?string $mensaje;
    // public ?array $errorMessages;

    // public function __construct(bool $success=true, $data = null,  $code=200,$mensaje = '', $errorMessages = []) {
    //     $this->success = $success;
    //     $this->data = $data;
    //     $this->code = $code;
    //     $this->mensaje = $mensaje;
    //     $this->errorMessages=$errorMessages;
    // }

    public bool $success;
    public mixed $data=[];
    public ?string $errorCode;
    public ?string $errorMessage;
    
    public function __construct(bool $success, $data = null, $errorCode = null, $errorMessage = null) {
        $this->success = $success;
        $this->data = $data;
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
    }
}
