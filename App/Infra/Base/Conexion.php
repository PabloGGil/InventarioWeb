<?php
namespace App\Infra\Base;
use PDO;
use PDOException;

class Conexion {
    private string $driver;
    private string $host;
    private int $port;
    private string $database;
    private string $username;
    private string $password;
    private string $charset;
    private array $options;
    private string $dsn;
    
    public function __construct(array $config) {
        $this->driver   = $config['driver'] ?? 'postgresql';
        $this->host     = $config['host'] ?? 'localhost';
        $this->port     = $config['port'] ?? 3306;
        $this->database = $config['database'];
        $this->username = $config['username'];
        $this->password = $config['password'];
        $this->charset  = $config['charset'] ?? 'utf8mb4';
        $this->options  = $config['options'] ?? [];
        $this->dsn      = $this->getDsn();
        
    }

    public function Conectar(): PDO {
        try{
           
            $conn= new PDO($this->dsn,$this->username,$this->password);
            return $conn;
        }catch(PDOException $e) {
            // echo "Error de conexión: " . $e->getMessage();
            throw new PDOException("Error de conexión: " . $e->getMessage(), (int)$e->getCode());
        }
    }
    public function getDsn(): string {
        return "{$this->driver}:host={$this->host};port={$this->port};dbname={$this->database}";
    }
    
    public function getUsername(): string { return $this->username; }
    public function getPassword(): string { return $this->password; }
    public function getOptions() : array { return $this->options; }
}
