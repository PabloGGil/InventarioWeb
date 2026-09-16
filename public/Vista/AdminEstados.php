<?php  
    require_once __DIR__ . '/../../vendor/autoload.php';
    use App\Infra\Router;
    $router = new Router();
    $router->Rutear();
    include "header.php";
?>
   
    <main>
      <div class="container_error hidden" id="container-error">    
            <div id="mensaje">
    
            </div>
        </div>
    <div class="container">
            <!-- Formulario para agregar/editar  -->
            <section id="form-section" class="formulario hidden ">
                <div class="form-container">
                    <h2 id="form-title">Lista de estados</h2>
                    
                    <form id="formulario">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" id="nombre" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="descripcion">Descripcion</label>
                                <input type="text" id="descripcion" name="descripcion" required>
                            </div>
                        </div>

                        <button type="button" class="btn-submit" id="submit-btn">Enviar</button>
                        <button type="button" class="btn-submit" id="cancel-btn" style="background: #6c757d; margin-top: 10px; ">Cancelar</button>
                    </form>
                </div>
            </section>
            
            <!-- Lista  -->
           
                <section id="list-section" class="lista ">
                <div class="form-container">
                    <h2>Lista de Usuarios</h2>
                    <div class="filtro-container">
                        <input type="text" 
                            class="form-control" 
                            id="filtro" 
                            placeholder="Filtrar por nombre de usuario(correo)...">
                        <button class="btn btn-secondary" id="btnLimpiar">Limpiar</button>
                    <button  class="btn-submit" id="add-btn">Agregar Estado</button>
                    <div id="container-data">
                        <!-- Los objetos se cargarán aquí dinámicamente -->
                    </div>
                </div>
            </section>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script  type="module" src="../js/main.js"></script> 
<?php include "footer.php" ?>    
