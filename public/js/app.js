// =============================================
// app.js — Navegación entre vistas e inicialización
// =============================================

function mostrarVista(id) {
    document.querySelectorAll('.vista').forEach(v => v.classList.remove('activa'));
    const el = document.getElementById(id);
    el.classList.add('activa');
    if (id === 'vista-admin') {
        el.style.display = 'flex';
        cargarAdmin();
    } else if (id === 'vista-tienda') {
        el.style.display = 'block';
        renderProductos(catalogoProductos);
        filtrar('todos');
        renderCarrito();
        // Asegurar que inicio esté visible al volver a la tienda
        if (typeof mostrarSeccionesInicio === 'function') {
            ocultarSeccionesExtra();
            mostrarSeccionesInicio();
            marcarNavActivo('inicio');
        }
    } else if (id === 'vista-login') {
        el.style.display = 'flex';
    }
}

// Cerrar dropdown al hacer clic fuera del buscador
document.addEventListener('click', function(e) {
    const barra    = document.getElementById('buscador-principal');
    const dropdown = document.getElementById('dropdown-busqueda');
    if (barra && dropdown && !barra.closest('.relative').contains(e.target)) {
        cerrarDropdown();
    }
});

// Cerrar modal de detalle al hacer clic en el fondo
document.getElementById('modal-detalle').addEventListener('click', function(e) {
    if (e.target === this) cerrarDetalle();
});

// Cerrar modal de registro al hacer clic en el fondo
document.getElementById('modal-registro').addEventListener('click', function(e) {
    if (e.target === this) cerrarRegistro();
});

// Enter en campo contraseña del login interno
const lPassEl = document.getElementById('l-pass');
if (lPassEl) {
    lPassEl.addEventListener('keydown', e => {
        if (e.key === 'Enter') hacerLogin();
    });
}

// =============================================
// INICIO DE LA APP
// =============================================
renderProductos(catalogoProductos);

(function() {
    const saved = sessionStorage.getItem('salinas_usuario');
    if (saved) {
        usuarioActual = JSON.parse(saved);
        const u = usuarioActual;
        actualizarNavbarSesion(true, u.nombre, u.rol);
        if (u.rol === 'admin') {
            document.getElementById('btn-ir-admin').classList.remove('hidden');
            mostrarVista('vista-admin');
            document.getElementById('vista-admin').style.display = 'flex';
        } else {
            document.getElementById('btn-ir-admin').classList.add('hidden');
            const heroSaludo = document.getElementById('hero-saludo');
            if (heroSaludo) heroSaludo.textContent = 'Bienvenido, ' + u.nombre;
            mostrarVista('vista-tienda');
        }
    } else {
        mostrarVista('vista-tienda');
    }

    // Si viene de login.html?registro=true, abrir modal de registro
    if (window.location.search.includes('registro=true')) {
        setTimeout(() => { abrirRegistro(); mostrarTab('registro'); }, 400);
    }

    // Marcar Inicio como activo por defecto
    if (typeof marcarNavActivo === 'function') marcarNavActivo('inicio');
})();
