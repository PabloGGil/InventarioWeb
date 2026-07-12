

// import{setupCrud } from '../admin.js';


export const rutinaConfig={
  entity: "rutina",
  fields: [ "id","usuario","nombre", "grupo_muscular","repeticiones", "series", "peso","fecha_inicio","fecha_fin"],
  columnas: [ "Ejercicio", "Musculo","Repeticiones", "Series", "Peso","Fecha Inicio","Fecha fin"],
  endpoints: {
    crear: "AsignarRutina/crearAsignacion",
    editar: "AsignarRutina/EditarRutina",
    eliminar: "AsignarRutina/EliminarRutina",
    listar: "AsignarRutina/listarRutina",
  },
  renderRow: (rutina) => `
    <tr id="tr-${rutina.id}">
      <td>${rutina.usuario}</td>
      <td>${rutina.nombre}</td>
      <td>${rutina.grupo_muscular}</td>
           
      <td>${rutina.repeticiones}</td>
      <td>${rutina.series}</td>
      <td>${rutina.peso}</td>
      <td>${rutina.fecha_inicio}</td>
      <td>${rutina.fecha_fin}</td>
      <td>
        <button class="btn-edit" onclick="editPlanes(${rutina.id})">Editar</button>
        <button class="btn-delete" onclick="deletePlanes(${rutina.id})">Eliminar</button>
      </td>
    </tr>
  `
};
