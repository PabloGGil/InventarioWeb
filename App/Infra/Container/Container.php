<?php
namespace App\Infra\Container;

class Container
{
    private array $services = [];
    private array $instances = [];
    private static ?self $instance = null;
    
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    /**
     * Registra un servicio en el contenedor.
     * Si $shared es true, actuará como Singleton (una sola conexión única).
     */
    public function set(string $name, callable $resolver, bool $shared = true): void
    {
        $this->services[$name] = [
            'resolver' => $resolver,
            'shared'   => $shared
        ];
    }

    /**
     * Obtiene el servicio solicitado.
     */
    public function get(string $name)
    {
        if (!isset($this->services[$name])) {
            throw new \Exception("El servicio '{$name}' no está registrado en el contenedor.");
        }

        // Si es compartido y ya se creó la instancia previa, se reutiliza
        if ($this->services[$name]['shared'] && isset($this->instances[$name])) {
            return $this->instances[$name];
        }

        // Ejecutamos la función creadora pasándole este mismo contenedor por si requiere otras dependencias
        $instance = $this->services[$name]['resolver']($this);

        if ($this->services[$name]['shared']) {
            $this->instances[$name] = $instance;
        }

        return $instance;
    }
}