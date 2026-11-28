import { PostData, getData } from './Api.js';
import {MostrarMensaje} from './Modal.js';
let inicializado = false; 
export function initAdmin(config) {

      console.log(`Inicializando modulo ${config.entity}...`);
      setupCrud(config);

}

export function setupCrud(config,customHandlers={}) {
  let currentEditingId = null;
//  MostrarMensaje('success', 'titulus', 'equipo eliminado exitosamente');  
  const {
    entity,
    fields,
    endpoints,
    renderRow,
    columnas,
  } = config;

  let arrayObjetos=[];
  const agregarBtn = document.getElementById('add-btn');
  const formulario = document.getElementById('formulario');
  const tituloFormulario = document.getElementById('form-title');
  const enviarBtn = document.getElementById('submit-btn');
  const cancelarBtn = document.getElementById('cancel-btn');
  const listaContainer = document.getElementById('container-data');
  // const containerError = document.getElementById('container-error');
  const seccionFormulario = document.getElementById('form-section');
  const seccionLista = document.getElementById('list-section');
  const filtro=document.getElementById('filtro');
  const indicadorCarga = document.getElementById('indicador-carga');
  const btnLimpiar = document.getElementById('btnLimpiar');

  lucide.createIcons();

  const modalElement = document.getElementById('detailModal');
  const detailModal = new bootstrap.Modal(modalElement);
  // Creacion de los manejadores en base al archivo de configuracion
  const handlers = {
    onCreate: customHandlers.onCreate || create,
    onEdit: customHandlers.onEdit || edit,
    onUpdate: customHandlers.onUpdate || update,
    onDelete: customHandlers.onDelete || remove,
    onList: customHandlers.onList || listar,
    onInit: customHandlers.onInit || null , // Para inicialización especial
    onShowEj: customHandlers.onShowEj || null
  };
  // console.log(handlers);
  // Esperar a que cargue la pagina
  if (document.readyState === 'loading') {
      // console.log("DOM aún cargando, esperando evento");
      document.addEventListener('DOMContentLoaded', iniciar);
  } else {
      // console.log("DOM ya cargado, ejecutando inmediatamente");
      iniciar();
  }

  function iniciar() {
   
    if (inicializado) {
          console.warn("initAdmin ya fue ejecutado, ignorando...");
          return;
      }
      inicializado = true;
      
      console.log("Iniciando aplicación");
      if (handlers.onInit) {
          handlers.onInit();
      }
      setupEventListeners();
      // containerError.classList.add('hidden');
      handlers.onList();
  }
  
  // Listeners --> boton enviar, boton agregar, boton cancelar y filtro
  function setupEventListeners() {
    enviarBtn.addEventListener('click', handleFormSubmit);
    agregarBtn.addEventListener('click', () => {
      MostrarSeccion('form');
      // if (handlers.onShowEj) {
      //     handlers.onShowEj();
      //   } else {
      //     // console.log('cargarEjercicios no está definida');
      //   }
      resetForm();
    });
    cancelarBtn.addEventListener('click', () => {
      MostrarSeccion('list');
      handlers.onList();
    });
    
    filtro.addEventListener('keyup',filtrarTabla);
    btnLimpiar.addEventListener('click',limpiarFiltro);
  }

  function handleFormSubmit(e) {
    if(!formulario.checkValidity()){
      e.preventDefault();
      console.log('El formulario tiene errores de validación. Envío detenido.');
      return;
    }

    const formData = new FormData(formulario);
    const dataObj = {};
    fields.forEach(f => {dataObj[f] = formData.get(f);
      // console.log("form data "+f +"valor "+ formData.get(f));
    });
    
    if (currentEditingId) {
      if (handlers.onUpdate) {
        handlers.onUpdate(currentEditingId,dataObj);
      }
    } else {
        // if(entity=="Usuario"){
        //   dataObj.passwd=EncriptarPasswd(dataObj.passwd);
        // }
        handlers.onCreate(e,dataObj)
    }   
  }

  function EncriptarPasswd(passwd){
    const secretKey = 'pp234';
    const passwordEnc = CryptoJS.AES.encrypt(passwd, secretKey).toString();
    return passwordEnc;
  }

  async function create(e,dataObj) {
    e.preventDefault();
    // try{
      let rta = await PostData(endpoints.crear, dataObj);
      console.log(rta);
      if (!rta.success) {
        // MostrarMensaje(rta.mensaje ,rta.code);
        MostrarMensaje('error', 'Error',  rta.mensaje || `No se pudo crear el ${entity}`);
        return;
      }
      MostrarMensaje('info', 'Informacion', `${entity} agregado correctamente`);
      MostrarSeccion('list');
      await listar();
    // }catch(error){
    //     // MostrarMensaje(rta.message +"---"+rta.code  ,"warning");
    // }
  }

/* -------------------------------------------
  Funcion EDIT -------------------------------
  -------------------------------------------*/
  function edit(id) {
    const row = document.querySelector(`#tr-${id}`);
    const datos = Array.from(row.cells).map(td => td.innerText);
    currentEditingId = id;
    // if(config.entity=="Planes"){
    //   const row = document.querySelector(`#tr-${id}`);
    //   editPlanes(row)
    // }else{
        
      tituloFormulario.textContent = `Editar ${entity}`;
      enviarBtn.textContent = `Actualizar ${entity}`;
      cancelarBtn.style.display = 'block';
      MostrarSeccion('form');
      fields.forEach((f, i) => {
        //Si hay fechas hay que convertirlas a formato ISO
        if(f=="fechanac"){
          const [dia, mes, año] = datos[i].split("/"); 
          const fechaISO = `${año}-${String(mes).padStart(2, '0')}-${String(dia).padStart(2, '0')}`;
          document.getElementById(f).value = fechaISO;
        }else{

          document.getElementById(f).value = datos[i];
        }
      });
    // }
  }

  /* -------------------------------------------
  Funcion UPDATE -------------------------------
  -------------------------------------------*/

  async function update(id, dataObj) {
    dataObj.id = id;
    const ok = await MostrarMensaje(
      'warning',
      'Confirmar Actualizacion',
      `¿Estás seguro de actualizar este ${entity}?`,
      {
        mostrarCancelar: true,
        textoAceptar: 'Sí, actualizar',
        textoCancelar: 'Cancelar',
      }
    );

    if (!ok) return;
    let rta = await PostData(endpoints.editar, dataObj);
    MostrarSeccion('list');
    listar();
    MostrarMensaje('info','Informacion',`${entity} actualizado correctamente`);
  }

  /* -------------------------------------------
  Funcion REMOVE -------------------------------
  -------------------------------------------*/
  async function remove(id) { 
    const ok = await MostrarMensaje(
      'warning',
      'Confirmar eliminación',
      `¿Estás seguro de eliminar este ${entity}?`,
      {
        mostrarCancelar: true,
        textoAceptar: 'Sí, eliminar',
        textoCancelar: 'Cancelar',
      }
    );

    if (!ok) return;
    let rta = await PostData(endpoints.eliminar,  id );
    if (!rta.success) {
      MostrarMensaje('error', 'Error', rta.mensaje || 'No se pudo eliminar');
      return;
    }
    MostrarMensaje('success', 'Informacion',  `${entity} eliminado correctamente`);
      // handlers.onList();
    MostrarSeccion('list');
    listar();
    if (currentEditingId === id) resetForm();
    
  }

  
/* -------------------------------------------
  Funcion LISTAR -------------------------------
  -------------------------------------------*/
  async function listar() {
    const rta = await getData(endpoints.listar);
    // console.log(rta);
    if (!rta.success) return;
    //   {
    //   MostrarMensaje(rta.mensaje, rta.estado);
    //   return;
    // }
    if (rta.data.length === 0) {
      listaContainer.innerHTML = `<div class="no-data">No hay ${entity}s registrados</div>`;
      return;
    }
    arrayObjetos=[...rta.data];
    let tableHTML = `
      <table class="table table-hover align-middle" id="tabla-${entity}">
        <thead class="table-light">
          <tr>
            ${columnas.map(f => `<th>${f}</th>`).join('')}
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
    `;

    rta.data.forEach(obj => {
      tableHTML += renderRow(obj, entity);
    });

    tableHTML += `</tbody></table>`;
    listaContainer.innerHTML = tableHTML;
  }

  /* -------------------------------------------
  Funciones AUXILIARES--------------------------
  -------------------------------------------*/
  function resetForm() {
    formulario.reset();
    currentEditingId = null;
    tituloFormulario.textContent = `Agregar Nuevo ${entity}`;
    enviarBtn.textContent = `Agregar ${entity}`;
  }

  async function cambioPWD($idusuario) {
        window.location.href = '../Vista/cambiar-passwd.php'; 
        const passwd=document.getElementById('passwd').value;
        const repasswd = document.getElementById('re-passwd').value;
        // const usuario=document.getElementById('user-name').textContent;
        if(passwd!=repasswd){
            alert("Las contraseñas no coinciden");
            return;
        }
        // Encriptar antes de enviar
        const secretKey = 'pp234';
        const passwordEnc = CryptoJS.AES.encrypt(passwd, secretKey).toString();
        const datos = {
            idUsuario: idusuario,
            password: passwordEnc,
        };
        const rta=await PostData(usuarioConfig.endpoints.cambioPWD,datos);
        
        if (rta.success) {
            alert("cambio exitoso");
            window.location.href = '../index.php';
        }
        else{
            alert("No se pudo cambiar la contraseña");
        }
        window.location.href = '../index.php';
    }

  function MostrarSeccion(section) {
    if (section === 'form') {
        // console.log("Mostrando formulario");
        seccionFormulario.classList.remove('hidden');
        seccionLista.classList.add('hidden');

    } else if (section === 'list') {
        // console.log("Mostrando lista");
        seccionFormulario.classList.add('hidden');
        seccionLista.classList.remove('hidden');   
    }
  }
  
  function filtrarTabla() {
    const filtro = document.getElementById('filtro').value.toLowerCase();
    const tabla = document.getElementById(`tabla-${entity}`);
    // console.log(`ehhhh  tabla-${entity}`);
    if (!tabla) return;
    
    const filas = tabla.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    const objVisibles = new Set();
    
    // Primero, determinar qué planes son visibles
    Array.from(filas).forEach(fila => {
        const obj = fila.getAttribute(`data-${entity}`);
        if (obj && obj.toLowerCase().includes(filtro)) {
            objVisibles.add(obj);
        }
    });
    
    // Luego, mostrar/ocultar filas según el usuario
    Array.from(filas).forEach(fila => {
        const obj = fila.getAttribute(`data-${entity}`);
        if (objVisibles.has(obj) || filtro === '') {
            fila.style.display = '';
        } else {
            fila.style.display = 'none';
        }
    });
        
    // Mostrar mensaje si no hay resultados
    const tbody = tabla.getElementsByTagName('tbody')[0];
    const filasVisibles = Array.from(filas).filter(fila => fila.style.display !== 'none').length;
    
    let mensajeNoResultados = document.getElementById('mensaje-no-resultados');
    
    if (filasVisibles === 0) {
      if (!mensajeNoResultados) {
          mensajeNoResultados = document.createElement('div');
          mensajeNoResultados.id = 'mensaje-no-resultados';
          mensajeNoResultados.className = 'no-resultados';
          mensajeNoResultados.textContent = 'No se encontraron OBJETOS que coincidan con el filtro';
          tabla.parentNode.insertBefore(mensajeNoResultados, tabla.nextSibling);
      }
    } else {
      if (mensajeNoResultados) {
          mensajeNoResultados.remove();
      }
    }
  }
  
  // Función para limpiar filtro
  function limpiarFiltro() {
      document.getElementById('filtro').value = '';
      filtrarTabla();
  }

  function detalle(id) {
      const estados = arrayObjetos.find(p => p.id === id);
      if (!estados) return;

      // Populate Modal Fields
      // document.getElementById('detail-img').src = estados.image || 'https://placehold.co/100x100?text=Sin+Imagen';
      document.getElementById('detail-code').innerText = estados.id;
      document.getElementById('detail-name').innerText = estados.nombre;
      // document.getElementById('detail-category').innerText = `Categoría: ${estados.category}`;
      // document.getElementById('detail-status-badge').innerHTML = estados.descripcion;
      // document.getElementById('detail-price').innerText = `$${parseFloat(estados.price).toFixed(2)}`;
      // document.getElementById('detail-stock').innerText = `${estados.stock} un.`;
      document.getElementById('detail-description').innerText = estados.description || 'Sin descripción adicional registrada para este objeto.';
      document.getElementById('detail-created').innerText = estados.createdAt || 'N/D';
      document.getElementById('detail-author').innerText = estados.createdBy || 'Sistema';

      // Configure action buttons inside modal
      document.getElementById('detail-edit-btn').onclick = function() {
          closeDetailModal();
          editItem(estados.id);
      };
      document.getElementById('detail-delete-btn').onclick = function() {
          closeDetailModal();
          confirmDelete(estados.id);
      };

      // Display animation
      const modal = document.getElementById('detail-modal') || document.getElementById('detailModal');
      
      detailModal.show();// showModal(modal);
  }
  
 

    function closeDetailModal() {
            hideModal(document.getElementById('detailModal'));
        }

  window[`detalle${entity}`] = detalle;
  window[`edit${entity}`] = edit;
  window[`delete${entity}`] = remove;
  window[`cambioPWD`] = cambioPWD;

}



// export function MostrarMensaje(texto,tipo = 'success'){
//   // const containerError = document.getElementById('container-error');  
//   // containerError.classList.remove('hidden');
//   // containerError.classList.add('container_'+tipo)
//   //   const divTexto = document.getElementById('mensaje_error');
//   //   const divHeader = document.getElementById('header_error');
//   //   divHeader.classList.add('container_'+tipo)
//   //   divHeader.innerHTML = `<div > ${tipo}</div>`;
//   //   divTexto.innerHTML  += `<div>${texto}</div>`;

//   // setTimeout(() => {
//   //   containerError.classList.add('hidden');
//   // },5000);

//   const errorElement = document.getElementById('errorModal');
//   const errorModal = new bootstrap.Modal(errorElement);
//    const codigo = document.getElementById('codigo-error');
//     const descripcion = document.getElementById('descripcion-error');

//       errorModal.show();
//       descripcion.innerText="Descripcion: " +texto;
//       codigo.innerText="Status: " +tipo;
// }

