// import{setupCrud } from '../admin.js';
const NombreEntidad = "Estados";

export const estadosConfig={
  entity: NombreEntidad,
  fields: [ "id","nombre","descripcion"],
  columnas: ["Nombre", "Descripcion" ],
  endpoints: {
    crear: "Estado/Crear",
    editar: "Estado/Editar",
    eliminar: "Estado/Eliminar",
    listar: "Estado/Listar",
    detalle: "Estado/Detalle"
  },
  renderRow: (ej) => `
    <tr data-${NombreEntidad}="${ej.nombre}" id="tr-${ej.id}">
      <td>${ej.nombre}</td>
      <td>${ej.descripcion}</td>
      <td>
        <button class="btn-detalle" onclick="detalleEstado(${ej.id})">Detalle</button>
        <button class="btn-edit" onclick="editEstado(${ej.id})">Editar</button>
        <button class="btn-delete" onclick="deleteEstado(${ej.id})">Eliminar</button>
      </td>
    </tr>
  `
}
