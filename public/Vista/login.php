<?php include "header.php" ; ?>

    <a href="../Vista/Logout.php"></a>
    <main>
        <div class="container">
            <div class="form-container">
                <h2>Ingreso</h2>
                <form id="userForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">Correo</label>
                            <input type="text" id="correo" name="correo" placeholder="Nombre de usuario/correo" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Contraseña</label>
                            <input type="password" id="password" name="password" placeholder="Ingrese su contraseña" required>
                        </div>
                    </div>
                    
                                   
                    <button id='btn-login' class="btn btn-submit">Enviar</button>
                </form>
            </div>
        </div>
    </main>
    <script type='module' src='../js/Login.js'></script>
    
 <?php include "footer.php" ?>