<?php  include "header.php" ?>
    <script>
    
    const iduser = <?php echo json_encode($idUsr); ?>;
    </script>
    <main>
        <div class="container">
            <div class="form-container">
                <h2>Rutina</h2>
                <div id="tabla-container">
                    <div class="loading" id="indicador-carga">
                        <span>Cargando datos...</span>
                    </div>
                </div>
                <div id="container-data">
                    <!-- Los datos se cargarán aquí dinámicamente -->
                </div>
            </div>
        </div>
    </main>
    <script type="module" src="../js/Modulos/ListarRutina.js"></script>
 <?php  include "footer.php" ?>
 