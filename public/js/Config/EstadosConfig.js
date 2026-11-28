// import{setupCrud } from '../admin.js';
const NombreEntidad = "Estados";

export const estadosConfig={
  entity: NombreEntidad,
  fields: [ "nombre","descripcion"],
  columnas: ["Nombre", "Descripcion" ],
  endpoints: {
    crear: "Estado/Crear",
    editar: "Estado/Editar",
    eliminar: "Estado/Eliminar",
    listar: "Estado/Listar",
    detalle: "Estado/Detalle"
  },
  renderRow: (obj, entity) =>
     `
      <tr id="tr-${obj.id}" data-${entity}="${obj.nombre}">
        
        <td>
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-2">
            ${obj.nombre}
          </span>
        </td>
        <td class="text-secondary">${obj.descripcion || '-'}</td>
        <td class="text-end">
          <div class="btn-group gap-1">
            <button onclick="detalle${entity}(${obj.id})" class="btn btn-sm btn-outline-info rounded-2 d-inline-flex align-items-center gap-1" data-bs-target="#detailModal" title="Ver Detalle">
              <i data-lucide="eye" style="width: 14px; height: 14px;"></i> Detalle
            </button>
            <button onclick="edit${entity}(${obj.id})" class="btn btn-sm btn-outline-warning rounded-2 d-inline-flex align-items-center gap-1" title="Editar">
              <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i> Editar
            </button>
            <button onclick="delete${entity}(${obj.id})" class="btn btn-sm btn-outline-danger rounded-2 d-inline-flex align-items-center gap-1" title="Eliminar">
              <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i> Eliminar
            </button>
          </div>
        </td>
      </tr>
    `
  
}
