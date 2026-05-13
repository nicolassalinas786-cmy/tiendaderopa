// ============================================================
// public/js/salinas.js
// JavaScript principal del frontend — Tienda Salinas
// ============================================================

const API = {
    usuarios:  'controllers/UsuarioController.php',
    productos: 'controllers/ProductoController.php',
    pedidos:   'controllers/PedidoController.php',
};

// ── Helper para llamadas a la API ────────────────────────────
async function apiCall(url, method = 'GET', body = null) {
    const opts = {
        method,
        headers: { 'Content-Type': 'application/json' },
    };
    if (body) opts.body = JSON.stringify(body);

    try {
        const res  = await fetch(url, opts);
        const data = await res.json();
        return data;
    } catch (e) {
        console.error('Error API:', e);
        return { error: 'Error de conexión con el servidor' };
    }
}

// ── Login ───────────────────────────────────────────────────
async function hacerLoginAPI(correo, password, rol) {
    return await apiCall(`${API.usuarios}?accion=login`, 'POST', { correo, password, rol });
}

// ── Registro ─────────────────────────────────────────────────
async function registrarAPI(datos) {
    return await apiCall(`${API.usuarios}?accion=registrar`, 'POST', datos);
}

// ── Productos ────────────────────────────────────────────────
async function cargarProductosAPI(categoria = 'todos') {
    const url = categoria === 'todos'
        ? `${API.productos}?accion=listar`
        : `${API.productos}?accion=listar&categoria=${categoria}`;
    return await apiCall(url);
}

async function buscarProductosAPI(query) {
    return await apiCall(`${API.productos}?accion=buscar&q=${encodeURIComponent(query)}`);
}

// ── Pedidos ─────────────────────────────────────────────────
async function crearPedidoAPI(items) {
    return await apiCall(`${API.pedidos}?accion=crear`, 'POST', { items });
}

async function misPedidosAPI() {
    return await apiCall(`${API.pedidos}?accion=mis-pedidos`);
}

// ── Admin — Productos ────────────────────────────────────────
async function crearProductoAPI(datos) {
    return await apiCall(`${API.productos}?accion=crear`, 'POST', datos);
}

async function editarProductoAPI(id, datos) {
    return await apiCall(`${API.productos}?accion=editar&id=${id}`, 'PUT', datos);
}

async function eliminarProductoAPI(id) {
    return await apiCall(`${API.productos}?accion=eliminar&id=${id}`, 'DELETE');
}

// ── Admin — Pedidos ──────────────────────────────────────────
async function cambiarEstadoPedidoAPI(id, estado) {
    return await apiCall(`${API.pedidos}?accion=estado&id=${id}`, 'PUT', { estado });
}

// ── Admin — Usuarios ─────────────────────────────────────────
async function listarUsuariosAPI() {
    return await apiCall(`${API.usuarios}?accion=listar`);
}

// ── Cerrar sesión ────────────────────────────────────────────
async function cerrarSesionAPI() {
    await apiCall(`${API.usuarios}?accion=logout`, 'POST');
}

// ── Utilidades UI ────────────────────────────────────────────
function mostrarToast(mensaje, tipo = 'exito') {
    const colores = {
        exito:   'bg-green-500',
        error:   'bg-red-500',
        info:    'bg-blue-500',
        warning: 'bg-amber-500',
    };
    const toast = document.createElement('div');
    toast.className = `fixed bottom-5 right-5 z-[999] ${colores[tipo]} text-white px-5 py-3 rounded-xl shadow-lg text-sm font-medium flex items-center gap-2 fade-in`;
    toast.innerHTML = `<i class="fas fa-check-circle"></i> ${mensaje}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

function formatearPrecio(precio) {
    return '$' + parseFloat(precio).toFixed(2);
}
