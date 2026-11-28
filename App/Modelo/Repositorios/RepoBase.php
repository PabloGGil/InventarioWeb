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
    public function findAll(int $limite = 1000, int $offset = 0): array 
    {
        
        $sql = "SELECT * FROM {$this->tabla} LIMIT {$limite} OFFSET {$offset}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // $rta=new Respuesta(true,array_map(fn($fila) => $this->mapToEntity($fila), $filas),0,"");
        $rta=array_map(fn($fila) => $this->mapToEntity($fila), $filas);
        return $filas ? $rta : null ;
    }


     public function BuscarPorNombre(string $nombre){
        $sql = "SELECT count(*) FROM {$this->tabla} WHERE nombre = :nombre ";
        $stmt = $this->db->prepare($sql);
        $existe=$stmt->execute([':nombre' => $nombre]);    
        $cantidad = (int) $stmt->fetchColumn();
        return $cantidad >0;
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
        
        return $fila ? $this->mapToEntity($fila):null;
       
    }

    /**
     * Elimina un registro por su ID.
     */
    public function Eliminar(int $id): bool 
    {
        try{    
            $sql = "DELETE FROM {$this->tabla} WHERE {$this->primaryKey} = :id";
            $stmt = $this->db->prepare($sql);

            return $stmt->execute([':id' => $id]);
        }catch(\PDOException $e){
             throw new BaseDatosException(
                'Error al eliminar registro en {$this->tabla}',
                [
                    'tabla'=> $this->tabla,                    
                    'sql_error'=> $e->getMessage()
                ],
                $e
            );
        }
    }

    /**
     * Crea un registro.
     */
    public function Agregar(array $data): int 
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
       
        return $this->db->lastInsertId();
    }

    /**
     * Actualiza un registro.
     */
    public function Actualizar(array $data): bool 
    {
       try{
            
            $id=$data['id'];
            unset ($data['id']);
            $placeholders="";
            foreach ($data as $key => $value) {
                $placeholders  = $placeholders . $key."=:".$key .",";
            }
            $placeholders=substr($placeholders, 0, -1);
            
            $sql = "UPDATE {$this->tabla} SET  {$placeholders} WHERE id={$id}";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute($data);
       }catch (\PDOException $e){
            throw new BaseDatosException(
                'Error Actualizando registro en {$this->tabla}',
                [
                    'tabla'=> $this->tabla,
                    'data' => $data,
                    'sql_error'=> $e->getMessage()
                ],
                $e
            );
        }
    }
    /**
     * Método abstracto que cada repositorio específico implementa 
     * para convertir un array asociativo de la BD en su objeto Entidad.
     */
    abstract protected function mapToEntity(array $data): object;
    
}

