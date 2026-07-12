<?php include "header.php" ?>

<main>
    <div class="container">
        <div class="form-container">
            <h2>Asignar Rutina</h2>
                        <!-- Tabla de Resumen de Selección -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> 
                        Resumen de Asignación
                        <span class="badge bg-dark text-white ms-2" id="totalEjercicios">0</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm" id="tablaResumen">
                            <thead class="table-light">
                                <tr>
                                    <th>Tipo</th>
                                    <th>Nombre</th>
                                    <th>Grupo Muscular</th>
                                    <th>Series</th>
                                    <th>Repeticiones</th>
                                    <th>Peso (kg)</th>
                                    <th style="width: 50px">Acción</th>
                                </tr>
                            </thead>
                            <tbody id="resumenBody">
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No hay ejercicios seleccionados</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn btn-danger" id="btnLimpiarTodo">
                            <i class="fas fa-trash"></i> Limpiar Todo
                        </button>
                        <button class="btn btn-primary" id="btnAsignar">
                            <i class="fas fa-save"></i> Asignar a Usuario
                        </button>
                    </div>
                </div>
            </div>

            <!-- Selección de Usuario -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user"></i> 
                        Seleccionar Usuario
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Usuario *</label>
                            <select id="usuarioSelect" class="form-select">
                                <option value="">Seleccione un usuario...</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Planes -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-list"></i> 
                        Planes de Entrenamiento
                    </h5>
                    <div>
                        <button type="button" class="btn btn-light btn-sm" id="seleccionarTodosPlanes">
                            <i class="fas fa-check-double"></i> Seleccionar Todos
                        </button>
                        <button type="button" class="btn btn-light btn-sm" id="deseleccionarTodosPlanes">
                            <i class="fas fa-times"></i> Deseleccionar Todos
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filtros para Planes -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" id="buscarPlan" 
                                placeholder="Buscar plan...">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filtroCategoriaPlan">
                                <option value="">Todas las categorías</option>
                                <option value="Fuerza">Fuerza</option>
                                <option value="Cardio">Cardio</option>
                                <option value="Flexibilidad">Flexibilidad</option>
                                <option value="Funcional">Funcional</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-secondary w-100" id="btnLimpiarFiltrosPlanes">
                                <i class="fas fa-eraser"></i> Limpiar Filtros
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de planes -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover" id="tablaPlanes">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" id="checkTodosPlanes">
                                    </th>
                                    <th>Nombre del Plan</th>
                                    <th>Descripción</th>
                                    <th>Categoría</th>
                                    <th>Ejercicios</th>
                                    <th>Fecha Inicio</th>
                                </tr>
                            </thead>
                            <tbody id="planesBody">
                                <tr>
                                    <td colspan="6" class="text-center">Cargando planes...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tabla de Ejercicios Sueltos -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-dumbbell"></i> 
                        Ejercicios Sueltos
                    </h5>
                    <div>
                        <button type="button" class="btn btn-light btn-sm" id="seleccionarTodosEjercicios">
                            <i class="fas fa-check-double"></i> Seleccionar Todos
                        </button>
                        <button type="button" class="btn btn-light btn-sm" id="deseleccionarTodosEjercicios">
                            <i class="fas fa-times"></i> Deseleccionar Todos
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filtros para Ejercicios -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="buscarEjercicio" 
                                placeholder="Buscar ejercicio...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filtroCategoriaEjercicio">
                                <option value="">Todas las categorías</option>
                                <option value="Fuerza">Fuerza</option>
                                <option value="Cardio">Cardio</option>
                                <option value="Flexibilidad">Flexibilidad</option>
                                <option value="Funcional">Funcional</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filtroGrupoMuscular">
                                <option value="">Todos los grupos</option>
                                <option value="Pecho">Pecho</option>
                                <option value="Espalda">Espalda</option>
                                <option value="Hombros">Hombros</option>
                                <option value="Brazos">Brazos</option>
                                <option value="Piernas">Piernas</option>
                                <option value="Abdomen">Abdomen</option>
                                <option value="Full Body">Full Body</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-secondary w-100" id="btnLimpiarFiltrosEjercicios">
                                <i class="fas fa-eraser"></i> Limpiar Filtros
                            </button>
                        </div>
                    </div>

                    <!-- Tabla de ejercicios -->
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover" id="tablaEjercicios">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">
                                        <input type="checkbox" id="checkTodosEjercicios">
                                    </th>
                                    <th>Ejercicio</th>
                                    <th>Grupo Muscular</th>
                                    <th>Categoría</th>
                                    <th>Dificultad</th>
                                    <th>Series</th>
                                    <th>Repeticiones</th>
                                    <th>Peso (kg)</th>
                                </tr>
                            </thead>
                            <tbody id="ejerciciosBody">
                                <tr>
                                    <td colspan="8" class="text-center">Cargando ejercicios...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script type="module" src="../js/Modulos/AsignarRutina.js"></script>


<?php include "footer.php" ?>