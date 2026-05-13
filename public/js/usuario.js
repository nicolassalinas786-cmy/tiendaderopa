// =============================================
// usuario.js — Sesión, login y navbar
// =============================================

function actualizarNavbarSesion(logueado, nombre, rol) {
    const invitado = document.getElementById('navbar-invitado');
    const usuario  = document.getElementById('navbar-usuario');
    if (logueado) {
        invitado.classList.add('hidden');
        usuario.classList.remove('hidden');
        document.getElementById('navbar-saludo').textContent = 'Hola, ' + nombre;
        document.getElementById('navbar-rol').textContent = rol === 'admin' ? 'Administrador' : 'Cliente';
        document.getElementById('avatar-letra').textContent = nombre.charAt(0).toUpperCase();
    } else {
        invitado.classList.remove('hidden');
        usuario.classList.add('hidden');
    }
}

function seleccionarRol(rol) {
    rolSeleccionado = rol;
    document.getElementById('rol-cliente').classList.toggle('selected', rol === 'cliente');
    document.getElementById('rol-admin').classList.toggle('selected', rol === 'admin');
    document.getElementById('hint-admin').classList.toggle('hidden', rol !== 'admin');
    document.getElementById('hint-cliente').classList.toggle('hidden', rol !== 'cliente');
}

function hacerLogin() {
    const email = document.getElementById('l-email').value.trim();
    const pass  = document.getElementById('l-pass').value;
    const err   = document.getElementById('l-error');
    if (!email || !pass) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return; }

    if (rolSeleccionado === 'admin') {
        if (email !== 'admin@salinas.com' || pass !== 'admin123') {
            err.textContent = 'Credenciales de administrador incorrectas.'; err.classList.remove('hidden'); return;
        }
        usuarioActual = { nombre: 'Administrador', email, rol: 'admin' };
        err.classList.add('hidden');
        actualizarNavbarSesion(true, 'Administrador', 'admin');
        mostrarVista('vista-admin');
        document.getElementById('vista-admin').style.display = 'flex';
    } else {
        if (!email.includes('@')) { err.textContent = 'Correo no válido.'; err.classList.remove('hidden'); return; }
        const nombre = email.split('@')[0];
        const nombreBonito = nombre.charAt(0).toUpperCase() + nombre.slice(1);
        usuarioActual = { nombre: nombreBonito, email, rol: 'cliente' };
        err.classList.add('hidden');
        actualizarNavbarSesion(true, nombreBonito, 'cliente');
        document.getElementById('hero-saludo').textContent = 'Bienvenido, ' + nombreBonito;
        document.getElementById('btn-ir-admin').classList.add('hidden');
        mostrarVista('vista-tienda');
        renderProductos(catalogoProductos);
        filtrar('todos');
        renderCarrito();
    }
}

function cerrarSesion() {
    usuarioActual = null;
    sessionStorage.removeItem('salinas_usuario');
    actualizarNavbarSesion(false);
    document.getElementById('btn-ir-admin').classList.add('hidden');
    // Destruir sesión PHP y redirigir
    window.location.href = 'logout.php';
}

function irTiendaYRegistrar() {
    usuarioActual = { nombre: 'Invitado', email: '', rol: 'cliente' };
    actualizarNavbarSesion(false);
    document.getElementById('hero-saludo').textContent = 'Bienvenido';
    mostrarVista('vista-tienda');
    renderProductos(catalogoProductos);
    renderCarrito();
    setTimeout(() => { abrirRegistro(); mostrarTab('registro'); }, 300);
}
