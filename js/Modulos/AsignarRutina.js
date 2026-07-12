import { getData, PostData } from '../Api.js';

let usuarios = [];
let planes = [];
let ejercicios = [];
let ejerciciosSeleccionados = new Map(); // Map<ejercicioId, {series, repeticiones, peso, origen, planNombre}>

// Cargar datos iniciales
async function cargarDatos() {
    await Promise.all([
        cargarUsuarios(),
        cargarPlanes(),
        cargarEjercicios()
    ]);
}

async function cargarUsuarios() {
    const rta = await getData('Usuario/ListarUsuarios');
    if (rta.success) {
        usuarios = rta.data;
        const select = document.getElementById('usuarioSelect');
        select.innerHTML = '<option value="">Seleccione un usuario...</option>' +
            usuarios.map(u => `<option value="${u.id}">${u.nombre} (${u.email})</option>`).join('');
    }
}

async function cargarPlanes() {
    const rta = await getData('Plan/ListarPlanes');
    if (rta.success) {
        planes = rta.data;
        aplicarFiltrosPlanes();
    }
}

async function cargarEjercicios() {
    const rta = await getData('Ejercicio/ListarEjercicios');
    if (rta.success) {
        ejercicios = rta.data;
        aplicarFiltrosEjercicios();
    }
}

// ==================== PLANES ====================
function aplicarFiltrosPlanes() {
    const buscarTexto = document.getElementById('buscarPlan').value.toLowerCase();
    const categoria = document.getElementById('filtroCategoriaPlan').value;
    
    let planesFiltrados = planes.filter(plan => {
        let coincide = true;
        
        if (buscarTexto && !plan.pnombre.toLowerCase().includes(buscarTexto)) {
            coincide = false;
        }
        
        if (categoria) {
            // Verificar si algún ejercicio del plan tiene la categoría
            const tieneCategoria = plan.ejercicios.some(ej => ej.categoria === categoria);
            if (!tieneCategoria) coincide = false;
        }
        
        return coincide;
    });
    
    mostrarPlanes(planesFiltrados);
}

function mostrarPlanes(planesFiltrados) {
    const tbody = document.getElementById('planesBody');
    
    if (planesFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No se encontraron planes</td></tr>';
        return;
    }
    
    tbody.innerHTML = planesFiltrados.map(plan => {
        // Verificar si el plan ya está seleccionado (todos sus ejercicios)
        const ejerciciosPlan = plan.ejercicios;
        const todosSeleccionados = ejerciciosPlan.length > 0 && 
            ejerciciosPlan.every(ej => ejerciciosSeleccionados.has(ej.id));
        
        return `
            <tr class="${todosSeleccionados ? 'seleccionado' : ''}" data-plan-id="${plan.id}">
                <td>
                    <input type="checkbox" class="checkbox-plan" data-id="${plan.id}" 
                           ${todosSeleccionados ? 'checked' : ''}>
                </td>
                <td>
                    <strong>${plan.pnombre}</strong>
                    <span class="badge-count">${plan.ejercicios.length} ejercicios</span>
                </td>
                <td>${plan.descripcion || 'Sin descripción'}</td>
                <td>
                    ${plan.ejercicios.map(e => e.categoria).filter((v,i,a)=>a.indexOf(v)===i).join(', ') || 'Variado'}
                </td>
                <td>
                    ${plan.ejercicios.slice(0, 3).map(e => 
                        `<span class="badge bg-secondary me-1">${e.nombre}</span>`
                    ).join('')}
                    ${plan.ejercicios.length > 3 ? `<span class="badge bg-secondary">+${plan.ejercicios.length - 3}</span>` : ''}
                </td>
                <td>${plan.fechaInicio || 'No especificada'}</td>
            </tr>
        `;
    }).join('');
    
    // Agregar event listeners a los checkboxes de planes
    document.querySelectorAll('.checkbox-plan').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            e.stopPropagation();
            const planId = parseInt(checkbox.dataset.id);
            // const plan = planes.find(p => p.id === planId);
            let plan=null;
            planes.forEach(obj => {
                console.log(obj);
                if(obj.id==planId){
                    plan=obj;
                }
            });
            if (checkbox.checked) {
                seleccionarPlan(plan);
            } else {
                deseleccionarPlan(plan);
            }
        });
    });
    
    // Agregar evento click a la fila de planes
    document.querySelectorAll('#planesBody tr').forEach(row => {
        const checkbox = row.querySelector('.checkbox-plan');
        if (checkbox) {
            row.addEventListener('click', (e) => {
                if (e.target.tagName === 'INPUT') return;
                checkbox.checked = !checkbox.checked;
                const event = new Event('change');
                checkbox.dispatchEvent(event);
            });
        }
    });
}

function seleccionarPlan(plan) {
    console.log(plan);
    plan.ejercicios.forEach(ejercicio => {
        if (!ejerciciosSeleccionados.has(ejercicio.idEjercicio)) {
            ejerciciosSeleccionados.set(ejercicio.idEjercicio, {
                series: ejercicio.series || 3,
                repeticiones: ejercicio.repeticiones || 10,
                peso: ejercicio.peso || '',
                origen: 'plan',
                planNombre: plan.pnombre
            });
        }
    });
    
    actualizarResumen();
    aplicarFiltrosEjercicios(); // Refrescar tabla de ejercicios
}

function deseleccionarPlan(plan) {
    plan.ejercicios.forEach(ejercicio => {
        if (ejerciciosSeleccionados.has(ejercicio.id)) {
            const item = ejerciciosSeleccionados.get(ejercicio.id);
            // Solo eliminar si viene de este plan
            if (item.origen === 'plan' && item.planNombre === plan.pnombre) {
                ejerciciosSeleccionados.delete(ejercicio.id);
            }
        }
    });
    
    actualizarResumen();
    aplicarFiltrosEjercicios();
}

// ==================== EJERCICIOS ====================
function aplicarFiltrosEjercicios() {
    const buscarTexto = document.getElementById('buscarEjercicio').value.toLowerCase();
    const categoria = document.getElementById('filtroCategoriaEjercicio').value;
    const grupoMuscular = document.getElementById('filtroGrupoMuscular').value;
    
    let ejerciciosFiltrados = ejercicios.filter(ejercicio => {
        let coincide = true;
        
        if (buscarTexto && !ejercicio.nombre.toLowerCase().includes(buscarTexto)) {
            coincide = false;
        }
        
        if (categoria && ejercicio.categoria !== categoria) {
            coincide = false;
        }
        
        if (grupoMuscular && ejercicio.grupo_muscular !== grupoMuscular) {
            coincide = false;
        }
        
        return coincide;
    });
    
    mostrarEjercicios(ejerciciosFiltrados);
}

function mostrarEjercicios(ejerciciosFiltrados) {
    const tbody = document.getElementById('ejerciciosBody');
    
    if (ejerciciosFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No se encontraron ejercicios</td></tr>';
        return;
    }
    
    tbody.innerHTML = ejerciciosFiltrados.map(ejercicio => {
        const seleccionado = ejerciciosSeleccionados.has(ejercicio.id);
        const detalles = ejerciciosSeleccionados.get(ejercicio.id) || { series: 3, repeticiones: 10, peso: '' };
        const origen = detalles.origen || 'manual';
        
        return `
            <tr class="${seleccionado ? 'seleccionado' : ''}" data-id="${ejercicio.id}">
                <td>
                    <input type="checkbox" class="checkbox-ejercicio" data-id="${ejercicio.id}" 
                           ${seleccionado ? 'checked' : ''}>
                </td>
                <td>
                    <strong>${ejercicio.nombre}</strong>
                    ${origen === 'plan' ? `<br><small class="text-muted">📋 ${detalles.planNombre}</small>` : ''}
                </td>
                <td>${ejercicio.grupo_muscular}</td>
                <td><span class="badge bg-info">${ejercicio.categoria}</span></td>
                <td><span class="badge bg-secondary">${ejercicio.dificultad || 'Media'}</span></td>
                <td>
                    <input type="number" class="form-control input-detalle input-series" 
                           value="${detalles.series}" min="1" max="10" step="1"
                           data-id="${ejercicio.id}"
                           ${!seleccionado ? 'disabled' : ''}>
                </td>
                <td>
                    <input type="number" class="form-control input-detalle input-reps" 
                           value="${detalles.repeticiones}" min="1" max="50" step="1"
                           data-id="${ejercicio.id}"
                           ${!seleccionado ? 'disabled' : ''}>
                </td>
                <td>
                    <input type="number" class="form-control input-detalle input-peso" 
                           value="${detalles.peso}" min="0" step="0.5"
                           data-id="${ejercicio.id}"
                           ${!seleccionado ? 'disabled' : ''}>
                </td>
            </tr>
        `;
    }).join('');
    
    // Agregar event listeners a los checkboxes de ejercicios
    document.querySelectorAll('.checkbox-ejercicio').forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            e.stopPropagation();
            const ejercicioId = parseInt(checkbox.dataset.id);
            if (checkbox.checked) {
                seleccionarEjercicio(ejercicioId);
            } else {
                deseleccionarEjercicio(ejercicioId);
            }
        });
    });
    
    // Agregar event listeners a los inputs
    document.querySelectorAll('.input-series, .input-reps, .input-peso').forEach(input => {
        input.addEventListener('change', (e) => {
            e.stopPropagation();
            const ejercicioId = parseInt(input.dataset.id);
            const campo = input.classList.contains('input-series') ? 'series' :
                         input.classList.contains('input-reps') ? 'repeticiones' : 'peso';
            const valor = input.value;
            actualizarDetalle(ejercicioId, campo, valor);
        });
    });
    
    // Agregar evento click a la fila de ejercicios
    document.querySelectorAll('#ejerciciosBody tr').forEach(row => {
        const checkbox = row.querySelector('.checkbox-ejercicio');
        if (checkbox) {
            row.addEventListener('click', (e) => {
                if (e.target.tagName === 'INPUT') return;
                checkbox.checked = !checkbox.checked;
                const event = new Event('change');
                checkbox.dispatchEvent(event);
            });
        }
    });
}

function seleccionarEjercicio(ejercicioId) {
    if (!ejerciciosSeleccionados.has(ejercicioId)) {
        console.log(ejerciciosSeleccionados)
        ejerciciosSeleccionados.set(ejercicioId, {
            series: 3,
            repeticiones: 10,
            peso: '',
            origen: 'manual',
            planNombre: ejercicioId
        });
    }
    
    // Habilitar inputs
    const row = document.querySelector(`#ejerciciosBody tr[data-id="${ejercicioId}"]`);
    if (row) {
        row.classList.add('seleccionado');
        row.querySelectorAll('.input-series, .input-reps, .input-peso').forEach(input => {
            input.disabled = false;
        });
    }
    
    actualizarResumen();
}

function deseleccionarEjercicio(ejercicioId) {
    ejerciciosSeleccionados.delete(ejercicioId);
    
    // Deshabilitar inputs
    const row = document.querySelector(`#ejerciciosBody tr[data-id="${ejercicioId}"]`);
    if (row) {
        row.classList.remove('seleccionado');
        row.querySelectorAll('.input-series, .input-reps, .input-peso').forEach(input => {
            input.disabled = true;
        });
    }
    
    actualizarResumen();
}

function actualizarDetalle(ejercicioId, campo, valor) {
    if (ejerciciosSeleccionados.has(ejercicioId)) {
        const ejercicio = ejerciciosSeleccionados.get(ejercicioId);
        if (campo === 'series' || campo === 'repeticiones') {
            ejercicio[campo] = parseInt(valor);
        } else if (campo === 'peso') {
            ejercicio[campo] = valor ? parseFloat(valor) : '';
        }
        ejerciciosSeleccionados.set(ejercicioId, ejercicio);
        actualizarResumen();
    }
}

function actualizarResumen() {
    const total = ejerciciosSeleccionados.size;
    document.getElementById('totalEjercicios').textContent = total;
    
    const tbody = document.getElementById('resumenBody');
    
    if (total === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No hay ejercicios seleccionados</td></tr>';
        return;
    }
    
    let html = '';
    ejerciciosSeleccionados.forEach((detalles, ejercicioId) => {
        const ejercicio = ejercicios.find(e => e.id == ejercicioId);
        if (ejercicio) {
            html += `
                <tr>
                    <td>
                        ${detalles.origen === 'plan' ? 
                            '<span class="badge bg-success">📋 Plan</span>' : 
                            '<span class="badge bg-info">✏️ Manual</span>'}
                    </td>
                    <td>
                        <strong>${ejercicio.nombre}</strong>
                        ${detalles.planNombre ? `<br><small class="text-muted">${detalles.planNombre}</small>` : ''}
                    </td>
                    <td>${ejercicio.grupo_muscular}</td>
                    <td>${detalles.series}</td>
                    <td>${detalles.repeticiones}</td>
                    <td>${detalles.peso || '-'}</td>
                    <td>
                        <button class="btn btn-danger btn-sm btn-icon eliminar-resumen" 
                                data-id="${ejercicioId}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }
    });
    
    tbody.innerHTML = html;
    
    // Agregar event listeners a botones de eliminar
    document.querySelectorAll('.eliminar-resumen').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const ejercicioId = parseInt(btn.dataset.id);
            deseleccionarEjercicio(ejercicioId);
            // Actualizar checkbox en tabla principal
            const checkbox = document.querySelector(`.checkbox-ejercicio[data-id="${ejercicioId}"]`);
            if (checkbox) {
                checkbox.checked = false;
            }
            // Actualizar checkbox del plan si corresponde
            actualizarCheckboxesPlanes();
        });
    });
}

function actualizarCheckboxesPlanes() {
    planes.forEach(plan => {
        const ejerciciosPlan = plan.ejercicios;
        const todosSeleccionados = ejerciciosPlan.length > 0 && 
            ejerciciosPlan.every(ej => ejerciciosSeleccionados.has(ej.id));
        
        const checkboxPlan = document.querySelector(`.checkbox-plan[data-id="${plan.id}"]`);
        if (checkboxPlan) {
            checkboxPlan.checked = todosSeleccionados;
        }
        
        const rowPlan = document.querySelector(`#planesBody tr[data-plan-id="${plan.id}"]`);
        if (rowPlan) {
            if (todosSeleccionados) {
                rowPlan.classList.add('seleccionado');
            } else {
                rowPlan.classList.remove('seleccionado');
            }
        }
    });
}

// ==================== ACCIONES GENERALES ====================
async function asignarEjercicios() {
    const usuarioId = document.getElementById('usuarioSelect').value;
    
    if (!usuarioId) {
        alert('Por favor, seleccione un usuario');
        return;
    }
    
    if (ejerciciosSeleccionados.size === 0) {
        alert('Por favor, seleccione al menos un ejercicio o plan');
        return;
    }
    
    const datosAsignacion = {
        id_usuario: parseInt(usuarioId),
        ejercicios: []
    };
    
    ejerciciosSeleccionados.forEach((detalles, ejercicioId) => {
        datosAsignacion.ejercicios.push({
            id_ejercicio: ejercicioId,
            series: detalles.series,
            repeticiones: detalles.repeticiones,
            peso: detalles.peso || null
        });
    });
    
    console.log('Enviando asignación:', datosAsignacion);
    
    try {
        const rta = await PostData('AsignarRutina/crearRutina', datosAsignacion);
        
        if (rta.success) {
            alert('✅ Ejercicios asignados correctamente al usuario');
            // Limpiar selección
            ejerciciosSeleccionados.clear();
            actualizarResumen();
            aplicarFiltrosPlanes();
            aplicarFiltrosEjercicios();
        } else {
            alert('❌ Error al asignar: ' + (rta.errorMessage || 'Error desconocido'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al conectar con el servidor');
    }
}

function limpiarTodo() {
    if (confirm('¿Está seguro de que desea limpiar toda la selección?')) {
        ejerciciosSeleccionados.clear();
        actualizarResumen();
        aplicarFiltrosPlanes();
        aplicarFiltrosEjercicios();
    }
}

function seleccionarTodosPlanes() {
    const checkboxes = document.querySelectorAll('.checkbox-plan');
    checkboxes.forEach(checkbox => {
        if (!checkbox.checked) {
            checkbox.checked = true;
            const planId = parseInt(checkbox.dataset.id);
            const plan = planes.find(p => p.id === planId);
            seleccionarPlan(plan);
        }
    });
}

function deseleccionarTodosPlanes() {
    const checkboxes = document.querySelectorAll('.checkbox-plan');
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.checked = false;
            const planId = parseInt(checkbox.dataset.id);
            const plan = planes.find(p => p.id === planId);
            deseleccionarPlan(plan);
        }
    });
}

function seleccionarTodosEjercicios() {
    const checkboxes = document.querySelectorAll('.checkbox-ejercicio');
    checkboxes.forEach(checkbox => {
        if (!checkbox.checked) {
            checkbox.checked = true;
            const ejercicioId = parseInt(checkbox.dataset.id);
            seleccionarEjercicio(ejercicioId);
        }
    });
}

function deseleccionarTodosEjercicios() {
    const checkboxes = document.querySelectorAll('.checkbox-ejercicio');
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            checkbox.checked = false;
            const ejercicioId = parseInt(checkbox.dataset.id);
            deseleccionarEjercicio(ejercicioId);
        }
    });
}

function limpiarFiltrosPlanes() {
    document.getElementById('buscarPlan').value = '';
    document.getElementById('filtroCategoriaPlan').value = '';
    aplicarFiltrosPlanes();
}

function limpiarFiltrosEjercicios() {
    document.getElementById('buscarEjercicio').value = '';
    document.getElementById('filtroCategoriaEjercicio').value = '';
    document.getElementById('filtroGrupoMuscular').value = '';
    aplicarFiltrosEjercicios();
}

// ==================== EVENT LISTENERS ====================
document.getElementById('btnAsignar').addEventListener('click', asignarEjercicios);
document.getElementById('btnLimpiarTodo').addEventListener('click', limpiarTodo);
document.getElementById('seleccionarTodosPlanes').addEventListener('click', seleccionarTodosPlanes);
document.getElementById('deseleccionarTodosPlanes').addEventListener('click', deseleccionarTodosPlanes);
document.getElementById('seleccionarTodosEjercicios').addEventListener('click', seleccionarTodosEjercicios);
document.getElementById('deseleccionarTodosEjercicios').addEventListener('click', deseleccionarTodosEjercicios);
document.getElementById('btnLimpiarFiltrosPlanes').addEventListener('click', limpiarFiltrosPlanes);
document.getElementById('btnLimpiarFiltrosEjercicios').addEventListener('click', limpiarFiltrosEjercicios);
document.getElementById('checkTodosPlanes').addEventListener('change', (e) => {
    if (e.target.checked) {
        seleccionarTodosPlanes();
    } else {
        deseleccionarTodosPlanes();
    }
});
document.getElementById('checkTodosEjercicios').addEventListener('change', (e) => {
    if (e.target.checked) {
        seleccionarTodosEjercicios();
    } else {
        deseleccionarTodosEjercicios();
    }
});

document.getElementById('buscarPlan').addEventListener('input', aplicarFiltrosPlanes);
document.getElementById('filtroCategoriaPlan').addEventListener('change', aplicarFiltrosPlanes);
document.getElementById('buscarEjercicio').addEventListener('input', aplicarFiltrosEjercicios);
document.getElementById('filtroCategoriaEjercicio').addEventListener('change', aplicarFiltrosEjercicios);
document.getElementById('filtroGrupoMuscular').addEventListener('change', aplicarFiltrosEjercicios);

// Inicializar
cargarDatos();