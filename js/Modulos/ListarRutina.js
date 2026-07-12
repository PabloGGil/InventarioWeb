import{PostData,getData } from '../Api.js';
import{setupCrud} from  '../admin.js'
import { rutinaConfig } from '../Config/RutinaConfig.js';
     
export function initRutinaModule() {

    const rutinaHandler= {
        onInit:null,
        onList: ListarRutina,
        // onShowEj: cargarEjercicios,
        // onCreate: guardarPlan,
        onDelete: editPlanes,
        onUpdate: guardarPlan,
    };
    console.log("Initializing Planes module...");
    setupCrud(rutinaConfig, rutinaHandler);
}

const containerError = document.getElementById('container-error');
let ejerciciosData=[];
//  const enviarBtn = document.getElementById('submit-btn');
//  const indicadorCarga = document.getElementById('indicador-carga');
const listaContainer = document.getElementById('container-data');
// let iduser=<?php echo json_encode($idUsr); ?>;
console.log(iduser);
ListarRutina(iduser);
 
async function ListarRutina(idUsuario) {
      // Ocultar loading
      console.log("---arranca listarRutina ---");
      if (idUsuario!=0){
     let x=rutinaConfig.endpoints.listar + "/id=" + idUsuario;
      const rta = await getData(x);
      if (!rta.success) {
        MostrarMensaje(rta.errorMessage, rta.errorCode);
        return;
      }
      const rutina=rta.data;
    //   console.log(planes);
      if (rutina.length === 0) {
          listaContainer.innerHTML = '<div class="no-resultados">No se encontraron rutina</div>';
          return;
      }
      // Crear tabla
      let html = `
          <table class="tabla" id="tabla-${rutinaConfig.entity}">                
          <thead>
            <tr>
              ${rutinaConfig.columnas.map(f => `<th>${f}</th>`).join('')}
            </tr>
          </thead>
          <tbody>
      `;
      const totalFilas = rutina.length;
      // Recorrer rutina para generar filas
      rutina.forEach(rut => {
        
        // Verificar si tiene ejercicios
        if (totalFilas > 0) {
            // Primera fila (con rowspan)
          html += `
            <tr  data-${rutinaConfig.entity}="${rut.usuario}" id='tr-${rut.id}'>
              <!--   <td rowspan="${totalFilas}" > -->
              <!--       ${rut.usuario}-->
               <!--      <span class="badge-count">(${totalFilas} Ejercicios)</span> -->
              <!--   </td>-->
             
                <td>
                    <span class="grupo-item">${rut.nombre}</span>
                </td>
                <td>
                    <span class="grupo-item">${rut.grupo_muscular}</span>
                </td>
                <td>
                    <span class="grupo-item">${rut.repeticiones}</span>
                </td>
                <td>
                    <span class="grupo-item">${rut.series}</span>
                </td>
                <td>
                    <span class="grupo-item">${rut.peso}</span>
                </td>
                 <td>
                    <span class="grupo-item">${rut.fecha_inicio}</span>
                </td>
                 <td>
                    <span class="grupo-item">${rut.fecha_fin}</span>
                </td>
                <td rowspan="${totalFilas}">
             
                </td>
            </tr>
          `;
        } else {
            // plan sin ejercicios
            html += `
                <tr  data-${rutinaConfig.entity}="${rut.pnombre}">
                    <td class="usuario-nombre">
                        ${rut.usuario}
                        <span class="badge-count">0 Ejercicios</span>
                    </td>
                    <td>${rut.usuario}</td>
                    <td>
                        <em style="color: #999;">Sin rutina asignados</em>
                    </td>
                </tr>
            `;
        }
        });
      
        html += `
                </tbody>
            </table>
        `;
      
        listaContainer.innerHTML = html;
    }
    }