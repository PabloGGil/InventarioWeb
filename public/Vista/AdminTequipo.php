<?php  
    require_once __DIR__ . '/../../vendor/autoload.php';
    include "header.php";
?>
<body>
<!-- <main class="py-4"> -->
    <!-- <div class=" hidden" id="container-error">    
      <div id="header_error"></div>  
      <div id="mensaje_error"></div>
    </div> -->

    <div class="container">
        <!-- Formulario para agregar/editar -->
        <section id="form-section" class="formulario hidden">
            <div class="form-container">
                <h2 id="form-title" class="fw-bold text-dark mb-4">Agregar Tipo Equipo</h2>
                
                <form id="formulario">
                    <div class="row g-3">
                        <div class="col-md-6 form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese el nombre" required />
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Ingrese la descripción" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="descripcion">Activo</label>
                            <!-- <input type="text" class="form-control" id="estado" name="estado" placeholder="Activo | Inactivo" required> -->
                             <select id="categoria" name="categoria" required>
                                <option value="" disabled selected>Seleccioná una opción</option>
                                <option value=1>Activo</option>
                                <option value=0>Inactivo</option>
                              </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <button type="button" class="btn btn-secondary rounded-3 px-4" id="cancel-btn">Cancelar</button>
                        <button type="button" class="btn btn-primary rounded-3 px-4" id="submit-btn">Guardar</button>
                    </div>
                </form>
            </div>
        </section>
            
        <!-- Lista -->
        <section id="list-section" class="lista">
            <div class="form-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="m-0 fw-bold text-dark">Lista de Estados</h2>
                    <button class="btn btn-primary btn-sm rounded-3 d-flex align-items-center gap-2 px-3 py-2" id="add-btn">
                        <i data-lucide="plus" style="width: 16px; height: 16px;"></i>
                        Agregar Tipo de Equipo
                    </button>
                </div>

                <div class="filtro-container d-flex align-items-center gap-2 mb-3">
                    <input type="text" class="form-control rounded-3" id="filtro" placeholder="Filtrar por nombre de estado...">
                    <button class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2" id="btnLimpiar">Limpiar</button>
                </div>

                <div id="container-data" class="table-responsive">
                    <!-- Los objetos se cargarán aquí dinámicamente -->
                </div>
            </div>
        </section>
    </div>
    <!-- ---------------------- -->
    <!-- Modal de Detalle       -->
    <!-- ---------------------- -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="false">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
          
          <!-- Modal Header con Fondo Oscuro -->
          <div class="modal-header bg-dark text-white p-4 border-0 position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
            <div class="d-flex align-items-center gap-3 w-100">
              <!-- <img id="detail-img" src="https://via.placeholder.com/80" alt="Producto" class="rounded-3 object-fit-cover bg-white p-1 border border-white-50 shadow" style="width: 80px; height: 80px;"> -->
              <div>
                <span id="detail-code" class="badge bg-primary-subtle text-primary font-monospace border border-primary-subtle mb-1">SKU-000</span>
                <h5 id="detail-name" class="modal-title fw-bold text-white mb-0" id="detailModalLabel">Nombre del Producto</h5>
              </div>
            </div>
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body p-4">
            <div class="d-flex flex-column gap-4">

              <!-- Métricas en Grid -->
              <div class="row g-2 p-3 bg-light rounded-3 border align-items-center text-center m-0">
                <div class="col-4">
                  <span class="d-block text-uppercase text-muted fw-semibold small">Estado</span>
                  <div id="detail-status-badge" class="mt-1">
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Activo</span>
                  </div>
                </div>
                <div class="col-4 border-start border-end">
                  <span class="d-block text-uppercase text-muted fw-semibold small">Precio Unitario</span>
                  <span id="detail-price" class="d-block fw-bold text-dark fs-6 mt-1">$1,250.00</span>
                </div>
                <div class="col-4">
                  <span class="d-block text-uppercase text-muted fw-semibold small">Stock Actual</span>
                  <span id="detail-stock" class="d-block fw-bold text-dark fs-6 mt-1">45 un.</span>
                </div>
              </div>

              <!-- Descripción -->
              <div>
                <h6 class="text-uppercase text-muted fw-bold small mb-2">Descripción del Producto</h6>
                <div id="detail-description" class="p-3 bg-light rounded-3 border text-secondary small">
                  Sin descripción disponible.
                </div>
              </div>

              <!-- Detalles Técnicos / Metadata -->
              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border">
                    <div class="p-2 bg-primary-subtle text-primary rounded-2 d-flex align-items-center">
                      <i data-lucide="calendar" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div>
                      <span class="text-muted d-block small">Fecha Alta</span>
                      <span id="detail-created" class="fw-semibold text-dark small">01/01/2026</span>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border">
                    <div class="p-2 bg-primary-subtle text-primary rounded-2 d-flex align-items-center">
                      <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                    </div>
                    <div>
                      <span class="text-muted d-block small">Registrado por</span>
                      <span id="detail-author" class="fw-semibold text-dark small">Admin</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Historial de Registro -->
              <div>
                <h6 class="text-uppercase text-muted fw-bold small mb-2">Historial de Registro</h6>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small text-secondary">
                  <li class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-success d-inline-block" style="width: 8px; height: 8px;"></span>
                    <span>Última modificación de stock hace 2 días</span>
                  </li>
                  <li class="d-flex align-items-center gap-2">
                    <span class="rounded-circle bg-primary d-inline-block" style="width: 8px; height: 8px;"></span>
                    <span>Publicado y auditado correctamente en catálogo</span>
                  </li>
                </ul>
              </div>

            </div>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light border-top p-3 d-flex justify-content-between">
            <button id="detail-delete-btn" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2 rounded-3">
              <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
              Eliminar
            </button>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-secondary btn-sm rounded-3" data-bs-dismiss="modal">Cerrar</button>
              <button id="detail-edit-btn" class="btn btn-primary btn-sm d-flex align-items-center gap-2 rounded-3">
                <i data-lucide="edit" style="width: 16px; height: 16px;"></i>
                Editar Producto
              </button>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- ---------------------- -->
    <!-- Modal de Errores       -->
    <!-- ---------------------- -->
    <?php include_once "./Modal.php" ?>
  </div>
</div>
<!-- </main> -->
</body>
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

    <script  type="module" src="../js/main.js"></script> 
<?php include "footer.php" ?>  