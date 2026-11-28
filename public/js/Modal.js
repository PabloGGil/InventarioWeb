

// Iconos según el tipo
const ICONS = {
  error:   '✕',
  warning: '!',
  success: '✓',
  info:    'i'
};

let onAcceptCallback = null;
let onCancelCallback = null;
let listenersEnganchados = false;

/**
 * Muestra el modal.
 * @param {string} tipo    - 'error' | 'warning' | 'success' | 'info'
 * @param {string} titulo  - Título del modal
 * @param {string} mensaje - Mensaje a mostrar
 * @param {object} opciones - { onAccept, mostrarCancelar, textoAceptar }
 */

function getElementosModal(){
  return{ 
    overlay      : document.getElementById('modalOverlay'),
    modalIcon    : document.getElementById('modalIcon'),
    modalTitle   : document.getElementById('modalTitle'),
    modalMessage : document.getElementById('modalMessage'),
    btnAccept    : document.getElementById('modalAccept'),
    btnCancel    : document.getElementById('modalCancel'),
    btnClose     : document.getElementById('modalClose'),
  }
}

function cerrarModal() {
  const eM=getElementosModal();
  if(eM.overlay) eM.overlay.classList.remove('active');
  document.body.style.overflow='';
  onAcceptCallback = null;
  onCancelCallback=null;
}

function engancharListeners() {
  if (listenersEnganchados) return;
  const els = getElementosModal();
  if (!els.overlay) return;   // HTML todavía no está, reintentamos la próxima

  els.btnAccept.addEventListener('click', () => {
    const ab=onAcceptCallback;
    cerrarModal();
    if (typeof ab === 'function') ab();
    // cerrarModal();
  });

  const cancelar = () => {
    const cb = onCancelCallback;
    cerrarModal();
    if (typeof cb === 'function') cb();
  };

  els.btnCancel.addEventListener('click', cancelar);
  els.btnClose.addEventListener('click', cancelar);
  els.overlay.addEventListener('click', (e) => {
    if (e.target === els.overlay) cancelar();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && els.overlay.classList.contains('active')) {
      cancelar();
    }
  });

  listenersEnganchados = true;
}

export function MostrarMensaje(tipo = 'error', titulo = 'Error', mensaje = '', opciones = {}) {
  const {
    onAccept = null,
    mostrarCancelar = false,
    textoAceptar = 'Aceptar',
    textoCancelar='Cancelar',
  } = opciones;

  engancharListeners(); 
  const eM = getElementosModal();

  if (!eM.overlay) {
    console.error('[Modal] No se encontró #modalOverlay. ¿Se incluyó Modal.php?');
    return Promise.resolve(false);
  }

  
  eM.modalIcon.className = `msg-icon ${tipo}`;
  eM.modalIcon.textContent = ICONS[tipo] || '!';
  eM.modalTitle.textContent = titulo;
  eM.modalMessage.textContent = mensaje;
  eM.btnAccept.textContent = textoAceptar;
  eM.btnCancel.textContent = textoCancelar;
  eM.btnCancel.style.display = mostrarCancelar ? 'inline-block' : 'none';


  return new Promise((resolve) => {
      onAcceptCallback = () => { if (onAccept) onAccept(); resolve(true); };
      onCancelCallback = () => { if (onCancel) onCancel(); resolve(false); };

      eM.overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
      setTimeout(() => (mostrarCancelar ? eM.btnCancel : eM.btnAccept).focus(), 250);
    });
}


window.MostrarMensaje = MostrarMensaje;
export default MostrarMensaje;