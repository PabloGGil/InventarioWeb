 <link rel="stylesheet" href="../css/Modal.css">
 <!-- Overlay del Modal -->
  <div id="modalOverlay" class="msg-overlay">
    <div class="msg" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      
      <!-- Icono -->
      <div id="modalIcon" class="msg-icon"></div>
      
      <!-- Título -->
      <h2 id="modalTitle" class="msg-title">Título</h2>
      
      <!-- Mensaje -->
      <p id="modalMessage" class="msg-message">Mensaje de error</p>
      
      <!-- Botones -->
      <div class="msg-actions">
        <button id="modalCancel" class="btn btn-secondary">Cancelar</button>
        <button id="modalAccept" class="btn btn-primary">Aceptar</button>
      </div>

      <!-- Botón de cerrar (X) -->
      <button id="modalClose" class="msg-close" aria-label="Cerrar">&times;</button>

    </div>
  </div>

  <script type="module" src="../js/Modal.js"></script>
