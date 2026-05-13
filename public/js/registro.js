// =============================================
// registro.js — Modal de registro de usuario
// =============================================

function abrirRegistro() {
    const m = document.getElementById('modal-registro');
    m.classList.remove('hidden');
    setTimeout(() => m.classList.add('visible'), 10);
    mostrarTab('registro');
    irPaso(1);
}

function cerrarRegistro() {
    const m = document.getElementById('modal-registro');
    m.classList.remove('visible');
    setTimeout(() => m.classList.add('hidden'), 300);
}

function mostrarTab(tab) {
    const iL = tab === 'login';
    document.getElementById('form-login').classList.toggle('hidden', !iL);
    document.getElementById('form-registro').classList.toggle('hidden', iL);
    document.getElementById('tab-login').classList.toggle('active', iL);
    document.getElementById('tab-registro').classList.toggle('active', !iL);
    if (!iL) irPaso(1);
}

function iniciarSesion() {
    const e   = document.getElementById('login-email').value.trim();
    const p   = document.getElementById('login-pass').value;
    const err = document.getElementById('login-error');
    if (!e || !p) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return; }
    if (!e.includes('@')) { err.textContent = 'Correo no válido.'; err.classList.remove('hidden'); return; }
    err.classList.add('hidden');
    cerrarRegistro();
}

function irPaso(n) {
    [1, 2, 3].forEach(i => document.getElementById('paso-' + i).classList.add('hidden'));
    document.getElementById('paso-exito').classList.add('hidden');
    if (n <= 3) document.getElementById('paso-' + n).classList.remove('hidden');
    actualizarIndicador(n);
}

function actualizarIndicador(paso) {
    for (let i = 1; i <= 3; i++) {
        const d = document.getElementById('dot-' + i);
        if (i < paso) {
            d.style.background = '#6b4f3a'; d.style.color = 'white';
            d.innerHTML = '<i class="fas fa-check" style="font-size:9px"></i>';
        } else if (i === paso) {
            d.style.background = '#6b4f3a'; d.style.color = 'white'; d.textContent = i;
        } else {
            d.style.background = '#e5e7eb'; d.style.color = '#9ca3af'; d.textContent = i;
        }
    }
    document.getElementById('line-1').style.background = paso > 1 ? '#6b4f3a' : '#e5e7eb';
    document.getElementById('line-2').style.background = paso > 2 ? '#6b4f3a' : '#e5e7eb';
}

function siguientePaso(a) {
    const err = document.getElementById('error-paso' + a);
    err.classList.add('hidden');
    if (a === 1) {
        const n  = document.getElementById('r-nombre').value.trim();
        const ap = document.getElementById('r-apellido').value.trim();
        const em = document.getElementById('r-email').value.trim();
        const t  = document.getElementById('r-telefono').value.trim();
        if (!n || !ap || !em || !t) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return; }
        if (!em.includes('@')) { err.textContent = 'Correo no válido.'; err.classList.remove('hidden'); return; }
    }
    if (a === 2) {
        const p  = document.getElementById('r-pass').value;
        const p2 = document.getElementById('r-pass2').value;
        if (p.length < 8) { err.textContent = 'Mínimo 8 caracteres.'; err.classList.remove('hidden'); return; }
        if (p !== p2)     { err.textContent = 'Las contraseñas no coinciden.'; err.classList.remove('hidden'); return; }
    }
    irPaso(a + 1);
}

function finalizarRegistro() {
    const d   = document.getElementById('r-direccion').value.trim();
    const ci  = document.getElementById('r-ciudad').value.trim();
    const cp  = document.getElementById('r-cp').value.trim();
    const t   = document.getElementById('r-terminos').checked;
    const err = document.getElementById('error-paso3');
    err.classList.add('hidden');
    if (!d || !ci || !cp) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return; }
    if (!t) { err.textContent = 'Acepta los términos.'; err.classList.remove('hidden'); return; }

    const nombre = document.getElementById('r-nombre').value.trim();
    document.getElementById('nombre-bienvenida').textContent = nombre;

    usuariosRegistrados.push({
        nombre:   nombre + ' ' + document.getElementById('r-apellido').value.trim(),
        correo:   document.getElementById('r-email').value.trim(),
        telefono: document.getElementById('r-telefono').value.trim(),
        ciudad:   ci,
        fecha:    new Date().toISOString().slice(0, 10),
        rol:      'cliente'
    });

    [1, 2, 3].forEach(i => document.getElementById('paso-' + i).classList.add('hidden'));
    document.getElementById('paso-exito').classList.remove('hidden');
    actualizarIndicador(4);
    carrito = [];
    renderCarrito();
}

function checkStrength(v) {
    let s = 0;
    if (v.length >= 8)           s++;
    if (/[A-Z]/.test(v))         s++;
    if (/[0-9]/.test(v))         s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    const c  = ['','#ef4444','#f97316','#eab308','#22c55e'];
    const l  = ['','Débil','Regular','Buena','Excelente'];
    const lc = ['','text-red-500','text-orange-500','text-yellow-500','text-green-500'];
    for (let i = 1; i <= 4; i++)
        document.getElementById('sb' + i).style.background = i <= s ? c[s] : '#e5e7eb';
    const lb = document.getElementById('strength-label');
    lb.textContent = v.length > 0 ? (l[s] || 'Débil') : '';
    lb.className   = 'text-xs mt-0.5 ' + (lc[s] || 'text-red-500');
}

function togglePass(id, btn) {
    const inp  = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
