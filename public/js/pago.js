// =============================================
// pago.js — Modal de pago (Nequi / Bancolombia)
// =============================================

let metodoPagoSeleccionado = null;

function abrirPago() {
    if (carrito.length === 0) return;

    // Verificar si el usuario está logueado
    const sesion = sessionStorage.getItem('salinas_usuario');
    if (!sesion) {
        // No está registrado — mostrar modal de registro
        cerrarCarrito();
        setTimeout(() => mostrarModalRegistroRequerido(), 350);
        return;
    }

    cerrarCarrito();
    setTimeout(() => {
        metodoPagoSeleccionado = null;
        document.getElementById('paso-metodo').classList.remove('hidden');
        document.getElementById('paso-datos').classList.add('hidden');
        document.getElementById('paso-confirmacion').classList.add('hidden');
        seleccionarMetodo(null);
        actualizarResumenPago();
        const modal = document.getElementById('modal-pago');
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.add('pago-visible'), 10);
    }, 350);
}

function cerrarPago() {
    const modal = document.getElementById('modal-pago');
    modal.classList.remove('pago-visible');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

function actualizarResumenPago() {
    const total = carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);
    const items = carrito.reduce((s, i) => s + i.cantidad, 0);
    document.getElementById('pago-total').textContent  = '$' + total.toFixed(2);
    document.getElementById('pago-items').textContent  = items + (items === 1 ? ' producto' : ' productos');

    const lista = document.getElementById('pago-lista');
    lista.innerHTML = carrito.map(i => `
        <div class="flex justify-between items-center text-sm py-1.5 border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-2">
                <img src="${i.imagen}" class="w-8 h-8 rounded-lg object-cover bg-gray-100" onerror="this.style.background='#e8d8c3'">
                <span class="text-gray-700 truncate max-w-[140px]">${i.nombre}</span>
                <span class="text-gray-400 text-xs">x${i.cantidad}</span>
            </div>
            <span class="font-semibold text-gray-800">$${(i.precio * i.cantidad).toFixed(2)}</span>
        </div>`).join('');
}

function seleccionarMetodo(metodo) {
    metodoPagoSeleccionado = metodo;

    // Resetear tarjetas
    document.querySelectorAll('.metodo-card').forEach(c => {
        c.classList.remove('metodo-activo');
    });

    if (metodo) {
        document.getElementById('card-' + metodo).classList.add('metodo-activo');
        document.getElementById('btn-continuar-pago').disabled = false;
        document.getElementById('btn-continuar-pago').classList.remove('opacity-50', 'cursor-not-allowed');
    } else {
        document.getElementById('btn-continuar-pago').disabled = true;
        document.getElementById('btn-continuar-pago').classList.add('opacity-50', 'cursor-not-allowed');
    }
}

function continuarAPago() {
    if (!metodoPagoSeleccionado) return;

    document.getElementById('paso-metodo').classList.add('hidden');
    document.getElementById('paso-datos').classList.remove('hidden');

    // Mostrar formulario según método
    document.getElementById('form-nequi').classList.toggle('hidden', metodoPagoSeleccionado !== 'nequi');
    document.getElementById('form-bancolombia').classList.toggle('hidden', metodoPagoSeleccionado !== 'bancolombia');

    const total = carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);
    document.getElementById('datos-total').textContent = '$' + total.toFixed(2);
    document.getElementById('datos-metodo').textContent =
        metodoPagoSeleccionado === 'nequi' ? 'Nequi' : 'Bancolombia';

    // Mostrar monto en los hints
    const montoStr = '$' + total.toFixed(2);
    const nMonto = document.getElementById('nequi-monto');
    const bMonto = document.getElementById('banco-monto');
    if (nMonto) nMonto.textContent = montoStr;
    if (bMonto) bMonto.textContent = montoStr;
}

function volverAMetodo() {
    document.getElementById('paso-datos').classList.add('hidden');
    document.getElementById('paso-metodo').classList.remove('hidden');
}

function confirmarPago() {
    // Validar campos según método
    if (metodoPagoSeleccionado === 'nequi') {
        const tel = document.getElementById('nequi-telefono').value.trim();
        const nom = document.getElementById('nequi-nombre').value.trim();
        if (!tel || tel.length < 10) {
            mostrarErrorPago('Ingresa un número de celular válido (10 dígitos).');
            return;
        }
        if (!nom) {
            mostrarErrorPago('Ingresa el nombre del titular.');
            return;
        }
    } else {
        const cc  = document.getElementById('banco-cuenta').value.trim();
        const nom = document.getElementById('banco-nombre').value.trim();
        const tip = document.getElementById('banco-tipo').value;
        if (!cc || cc.length < 6) {
            mostrarErrorPago('Ingresa un número de cuenta válido.');
            return;
        }
        if (!nom) {
            mostrarErrorPago('Ingresa el nombre del titular.');
            return;
        }
        if (!tip) {
            mostrarErrorPago('Selecciona el tipo de cuenta.');
            return;
        }
    }

    ocultarErrorPago();

    // Guardar copia del carrito antes de procesar
    const carritoGuardado = [...carrito];

    // Simular procesamiento
    const btn = document.getElementById('btn-confirmar-pago');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...';
    btn.disabled = true;

    setTimeout(() => {
        document.getElementById('paso-datos').classList.add('hidden');
        document.getElementById('paso-confirmacion').classList.remove('hidden');

        const total = carritoGuardado.reduce((s, i) => s + i.precio * i.cantidad, 0);
        const ref   = 'SAL-' + Date.now().toString().slice(-8);
        document.getElementById('conf-referencia').textContent = ref;
        document.getElementById('conf-total').textContent      = '$' + total.toFixed(2);
        document.getElementById('conf-metodo').textContent     =
            metodoPagoSeleccionado === 'nequi' ? 'Nequi' : 'Bancolombia';

        // Guardar en historial
        const metodoNombre = metodoPagoSeleccionado === 'nequi' ? 'Nequi' : 'Bancolombia';
        if (typeof guardarPedidoEnHistorial === 'function') {
            guardarPedidoEnHistorial(ref, carritoGuardado, total, metodoNombre);
        }

        // Vaciar carrito
        carrito = [];
        renderCarrito();

        btn.innerHTML = '<i class="fas fa-check mr-2"></i>Confirmar pago';
        btn.disabled  = false;
    }, 2000);}

function mostrarErrorPago(msg) {
    const el = document.getElementById('pago-error');
    el.textContent = msg;
    el.classList.remove('hidden');
}

function ocultarErrorPago() {
    document.getElementById('pago-error').classList.add('hidden');
}

function finalizarYCerrar() {
    cerrarPago();
    mostrarToast('¡Pedido realizado con éxito! 🎉', 'exito');
    // Abrir mis pedidos automáticamente para que vea su pedido
    setTimeout(() => {
        if (typeof abrirModalPedidos === 'function') abrirModalPedidos();
    }, 500);
}
