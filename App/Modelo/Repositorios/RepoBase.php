<?php
namespace App\Modelo\Repositorios;
use PDO;
use App\Infra\Respuesta;
use App\Excepciones\BaseDatosException;
// use DatabaseException;

abstract class RepoBase{
    protected PDO $db;
    protected string $tabla;
    protected string $primaryKey = 'id';


    public function __construct(PDO $db) 
    {
        $this->db = $db;
    }

    /**
     * Obtiene todos 1000 primeros registros de la tabla.
     */
    public function findAll(int $limite = 1000, int $offset = 0): Respuesta 
    {
        
        $sql = "SELECT * FROM {$this->tabla} LIMIT {$limite} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $rta=new Respuesta(true,array_map(fn($fila) => $this->mapToEntity($fila), $filas),"","");
        return $rta;
    }

    /**
     * Busca un registro por su ID primario.
     */
    public function findById(int $id): ?object 
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        // $rta=new Respuesta(true,$this->mapToEntity($fila),"","");
        // $rta=false;
        // if (!$fila){
        return $fila ? $this->mapToEntity($fila):null;
        // }
        // return $rta;
    }

    /**
     * Elimina un registro por su ID.
     */
    public function delete(int $id): bool 
    {
        $sql = "DELETE FROM {$this->tabla} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }

    /**
     * Crea un registro.
     */
    public function create(array $data): int 
    {
       try{
            // 1. Obtener los nombres de las columnas
            $columnas = array_keys($data);
            $campos = implode(', ', $columnas);

            // 2. Crear los placeholders para PDO (:nombre, :precio, etc.)
            $placeholders = ':' . implode(', :', $columnas);

            // 3. Armar la consulta dinámicamente
            // Queda como: INSERT INTO productos (nombre, precio) VALUES (:nombre, :precio)
            $sql = "INSERT INTO {$this->tabla} ({$campos}) VALUES ({$placeholders})";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($data);
       }catch (\PDOException $e){
            throw new BaseDatosException(
                'Error Creando registro en {$this->tabla}',
                [
                    'tabla'=> $this->tabla,
                    'data' => $data,
                    'sql_error'=> $e->getMessage()
                ],
                $e
            );
        }
       
        // 4. Retornar el ID autogenerado
        return (int) $this->db->lastInsertId();
    }

    /**
     * Método abstracto que cada repositorio específico implementa 
     * para convertir un array asociativo de la BD en su objeto Entidad.
     */
    abstract protected function mapToEntity(array $data): object;
    
}

