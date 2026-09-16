<?php 
    require_once __DIR__ . '/../vendor/autoload.php';
    use App\Bootstrap\Bootstrap;
    use App\infra\Router;
    use App\Modelo\Repositorios\RepoEstado;
    use App\Infra\Container\Container;
    use App\Modelo\Servicios\ServicioEstado;
    
    // Cargo las variables de entorno
    $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ .'/..');
    $dotenv->load();
    
    Bootstrap::init();
    if (isset($_GET['controlador'])) {
        $router = new Router();
        // El router ejecuta el controlador que devuelve los datos (ej: JSON)
        $router->Rutear(); 
        
        // DETENER la ejecución aquí para que no imprima el header/footer HTML de index.php
        exit; 
    }
    
    // include_once __DIR__ .'./test.php';

    include_once __DIR__."/Vista/header.php" 
?>

    <main>
        <div class="container">
            <div class="form-container">
                <h2>Pagina principal</h2>
                <img src="./Imagenes/fondo.jpg" width="600" height="400" text-align="center" alt="Logo">
            </div>
    </main>
    
<?php include_once __DIR__."/Vista/footer.php" ?> 
    <script type="module" src="./js/admin.js">   </script> 
</body>
</html>