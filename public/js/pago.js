// =============================================
// pago.js — Modal de pago (Nequi / Bancolombia)
// =============================================

let metodoPagoSeleccionado = null;

function cop(v) {
    return '$' + Number(v).toLocaleString('es-CO');
}

function abrirPago() {
    if (carrito.length === 0) return;

    const sesion = sessionStorage.getItem('salinas_usuario');
    if (!sesion) {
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
    document.getElementById('pago-total').textContent = cop(total);
    document.getElementById('pago-items').textContent = items + (items === 1 ? ' producto' : ' productos');

    const lista = document.getElementById('pago-lista');
    lista.innerHTML = carrito.map(i => `
        <div class="flex justify-between items-center text-sm py-1.5 border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-2">
                <img src="${i.imagen}" class="w-8 h-8 rounded-lg object-cover bg-gray-100" onerror="this.style.background='#e8d8c3'">
                <span class="text-gray-700 truncate max-w-[140px]">${i.nombre}</span>
                <span class="text-gray-400 text-xs">x${i.cantidad}</span>
            </div>
            <span class="font-semibold text-gray-800">${cop(i.precio * i.cantidad)}</span>
        </div>`).join('');
}

function seleccionarMetodo(metodo) {
    metodoPagoSeleccionado = metodo;
    document.querySelectorAll('.metodo-card').forEach(c => c.classList.remove('metodo-activo'));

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

    document.getElementById('form-nequi').classList.toggle('hidden', metodoPagoSeleccionado !== 'nequi');
    document.getElementById('form-bancolombia').classList.toggle('hidden', metodoPagoSeleccionado !== 'bancolombia');

    const total    = carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);
    const montoStr = cop(total);
    document.getElementById('datos-total').textContent   = montoStr;
    document.getElementById('datos-metodo').textContent  = metodoPagoSeleccionado === 'nequi' ? 'Nequi' : 'Bancolombia';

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
    if (metodoPagoSeleccionado === 'nequi') {
        const tel = document.getElementById('nequi-telefono').value.trim();
        const nom = document.getElementById('nequi-nombre').value.trim();
        if (!tel || tel.length < 10) { mostrarErrorPago('Ingresa un número de celular válido (10 dígitos).'); return; }
        if (!nom)                    { mostrarErrorPago('Ingresa el nombre del titular.'); return; }
    } else {
        const cc  = document.getElementById('banco-cuenta').value.trim();
        const nom = document.getElementById('banco-nombre').value.trim();
        const tip = document.getElementById('banco-tipo').value;
        if (!cc || cc.length < 6) { mostrarErrorPago('Ingresa un número de cuenta válido.'); return; }
        if (!nom)                  { mostrarErrorPago('Ingresa el nombre del titular.'); return; }
        if (!tip)                  { mostrarErrorPago('Selecciona el tipo de cuenta.'); return; }
    }

    ocultarErrorPago();

    const carritoGuardado = [...carrito];
    const btn = document.getElementById('btn-confirmar-pago');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...';
    btn.disabled  = true;

    setTimeout(() => {
        document.getElementById('paso-datos').classList.add('hidden');
        const confDiv = document.getElementById('paso-confirmacion');
        confDiv.classList.remove('hidden');

        const total        = carritoGuardado.reduce((s, i) => s + i.precio * i.cantidad, 0);
        const subtotal     = total;
        const iva          = Math.round(subtotal * 0.19);
        const ref          = 'POS-' + Date.now().toString().slice(-6);
        const ahora        = new Date();
        const fecha        = ahora.toLocaleDateString('es-CO') + ' ' +
                             ahora.toLocaleTimeString('es-CO', { hour:'2-digit', minute:'2-digit' });
        const metodoNombre = metodoPagoSeleccionado === 'nequi' ? 'Nequi' : 'Bancolombia';
        const sesion       = sessionStorage.getItem('salinas_usuario');
        const usuario      = sesion ? JSON.parse(sesion) : { nombre: 'Cliente' };

        // ── Recibo POS ────────────────────────────────────────
        confDiv.innerHTML = `
        <div style="font-family:'Courier New',monospace;font-size:12px;color:#111;padding:16px 12px;max-width:300px;margin:0 auto">

            <div style="text-align:center;border-bottom:2px solid #111;padding-bottom:10px;margin-bottom:10px">
                <p style="font-size:16px;font-weight:900;margin:0 0 4px">SALINAS ORIGINAL</p>
                <p style="margin:1px 0">NIT: 900.123.456-7</p>
                <p style="margin:1px 0">Calle 10 # 5-32, Rivera - Huila</p>
                <p style="margin:1px 0">Tel: 321 351 8317</p>
                <p style="margin:1px 0">Resolución DIAN 2024/001</p>
                <p style="margin:1px 0">Responsable de IVA</p>
            </div>

            <div style="text-align:center;margin-bottom:10px">
                <p style="font-size:14px;font-weight:900;margin:0">Factura de venta : ${ref}</p>
            </div>

            <div style="border-bottom:1px dashed #111;padding-bottom:8px;margin-bottom:8px">
                <p style="margin:2px 0">Fecha&nbsp;&nbsp;&nbsp;: ${fecha}</p>
                <p style="margin:2px 0">Cliente : ${usuario.nombre.toUpperCase()}</p>
                <p style="margin:2px 0">Pago&nbsp;&nbsp;&nbsp;&nbsp;: ${metodoNombre.toUpperCase()}</p>
            </div>

            <div style="border-bottom:1px dashed #111;padding-bottom:8px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between;font-weight:900;margin-bottom:4px;border-bottom:1px solid #ccc;padding-bottom:3px">
                    <span style="width:25px">CT</span>
                    <span style="flex:1">Descripción</span>
                    <span style="text-align:right;min-width:75px">Valor</span>
                </div>
                ${carritoGuardado.map(i => `
                <div style="display:flex;justify-content:space-between;margin:3px 0">
                    <span style="width:25px">${i.cantidad}</span>
                    <span style="flex:1;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;max-width:140px">${i.nombre}</span>
                    <span style="text-align:right;min-width:75px">${Number(i.precio * i.cantidad).toLocaleString('es-CO')}</span>
                </div>`).join('')}
            </div>

            <div style="border-bottom:2px solid #111;padding-bottom:8px;margin-bottom:8px">
                <div style="display:flex;justify-content:space-between;margin:2px 0">
                    <span>SUBTOTAL</span>
                    <span>${Number(subtotal).toLocaleString('es-CO')}</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin:2px 0">
                    <span>IVA (19%)</span>
                    <span>${Number(iva).toLocaleString('es-CO')}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:900;margin-top:6px">
                    <span>Total:</span>
                    <span>${Number(total).toLocaleString('es-CO')}</span>
                </div>
            </div>

            <div style="border-bottom:1px dashed #111;padding-bottom:8px;margin-bottom:8px;text-align:center">
                <p style="font-weight:700;margin:0 0 4px">Forma de Pago</p>
                <div style="display:flex;justify-content:space-between">
                    <span>${metodoNombre}</span>
                    <span>${Number(total).toLocaleString('es-CO')}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-weight:900;margin-top:4px">
                    <span>Cambio:</span><span>0</span>
                </div>
            </div>

            <div style="text-align:center;font-size:11px;color:#555;margin-bottom:14px">
                <p style="margin:2px 0">¡Gracias por tu compra!</p>
                <p style="margin:2px 0">Elaborado por: Salinas/POS</p>
                <p style="margin:2px 0">www.salinasoriginal.com</p>
                <p style="margin:4px 0;font-size:10px">Ref: ${ref}</p>
            </div>

            <div style="display:flex;gap:8px">
                <button onclick="imprimirRecibo()"
                    style="flex:1;padding:10px;background:#4b3621;color:white;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:12px;font-family:sans-serif">
                    🖨️ Imprimir
                </button>
                <button onclick="finalizarYCerrar()"
                    style="flex:1;padding:10px;background:#f3f4f6;color:#374151;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:12px;font-family:sans-serif">
                    ✅ Cerrar
                </button>
            </div>
        </div>`;

        // Guardar en historial
        if (typeof guardarPedidoEnHistorial === 'function') {
            guardarPedidoEnHistorial(ref, carritoGuardado, total, metodoNombre);
        }

        carrito = [];
        renderCarrito();

        btn.innerHTML = '<i class="fas fa-check mr-2"></i>Confirmar pago';
        btn.disabled  = false;

        // ── Abrir recibo POS automáticamente ─────────────────
        abrirReciboPOS(ref, fecha, usuario, carritoGuardado, subtotal, iva, total, metodoNombre);

    }, 2000);
}

function abrirReciboPOS(ref, fecha, usuario, items, subtotal, iva, total, metodo) {
    const html = `<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo ${ref} — Salinas Original</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #111;
            background: white;
            padding: 20px;
            max-width: 320px;
            margin: 0 auto;
        }
        .center  { text-align: center; }
        .bold    { font-weight: 900; }
        .line-solid  { border-top: 2px solid #111; margin: 8px 0; }
        .line-dashed { border-top: 1px dashed #111; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .row-header { display: flex; justify-content: space-between; font-weight: 900; border-bottom: 1px solid #ccc; padding-bottom: 3px; margin-bottom: 4px; }
        .col-ct   { width: 28px; flex-shrink: 0; }
        .col-desc { flex: 1; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; max-width: 155px; }
        .col-val  { text-align: right; min-width: 70px; flex-shrink: 0; }
        .total-row { display: flex; justify-content: space-between; font-size: 16px; font-weight: 900; margin-top: 6px; }
        .footer   { text-align: center; font-size: 11px; color: #555; margin-top: 10px; }
        .btn-wrap { display: flex; gap: 8px; margin-top: 16px; }
        .btn { flex: 1; padding: 10px; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 13px; font-family: sans-serif; }
        .btn-print  { background: #4b3621; color: white; }
        .btn-cerrar { background: #f3f4f6; color: #374151; }
        @media print {
            .btn-wrap { display: none !important; }
            body { padding: 5px; }
        }
    </style>
</head>
<body>

    <!-- Encabezado -->
    <div class="center">
        <p class="bold" style="font-size:16px">SALINAS ORIGINAL</p>
        <p>NIT: 900.123.456-7</p>
        <p>Calle 10 # 5-32, Rivera - Huila</p>
        <p>Tel: 321 351 8317</p>
        <p>Resolución DIAN 2024/001</p>
        <p>Responsable de IVA</p>
    </div>

    <div class="line-solid"></div>

    <div class="center">
        <p class="bold" style="font-size:14px">Factura de venta : ${ref}</p>
    </div>

    <div class="line-dashed"></div>

    <!-- Datos cliente -->
    <p>Fecha&nbsp;&nbsp;&nbsp;: ${fecha}</p>
    <p>Cliente : ${usuario.nombre.toUpperCase()}</p>
    <p>Pago&nbsp;&nbsp;&nbsp;&nbsp;: ${metodo.toUpperCase()}</p>

    <div class="line-dashed"></div>

    <!-- Productos -->
    <div class="row-header">
        <span class="col-ct">CT</span>
        <span class="col-desc">Descripción</span>
        <span class="col-val">Valor</span>
    </div>
    ${items.map(i => `
    <div class="row">
        <span class="col-ct">${i.cantidad}</span>
        <span class="col-desc">${i.nombre}</span>
        <span class="col-val">${Number(i.precio * i.cantidad).toLocaleString('es-CO')}</span>
    </div>`).join('')}

    <div class="line-dashed"></div>

    <!-- Totales -->
    <div class="row"><span>SUBTOTAL</span><span>${Number(subtotal).toLocaleString('es-CO')}</span></div>
    <div class="row"><span>IVA (19%)</span><span>${Number(iva).toLocaleString('es-CO')}</span></div>
    <div class="total-row"><span>Total:</span><span>${Number(total).toLocaleString('es-CO')}</span></div>

    <div class="line-solid"></div>

    <!-- Forma de pago -->
    <div class="center bold" style="margin-bottom:4px">Forma de Pago</div>
    <div class="row"><span>${metodo}</span><span>${Number(total).toLocaleString('es-CO')}</span></div>
    <div class="row bold"><span>Cambio:</span><span>0</span></div>

    <div class="line-dashed"></div>

    <!-- Pie -->
    <div class="footer">
        <p>Elaborado por: Salinas/POS</p>
        <p>www.salinasoriginal.com</p>
        <p style="margin-top:4px;font-size:10px">Ref: ${ref}</p>
        <p style="margin-top:6px;font-size:12px;font-weight:700">¡Gracias por tu compra!</p>
    </div>

    <!-- Botones -->
    <div class="btn-wrap">
        <button class="btn btn-print" onclick="window.print()">🖨️ Imprimir</button>
        <button class="btn btn-cerrar" onclick="window.close()">✖ Cerrar</button>
    </div>

</body>
</html>`;

    const ventana = window.open('', '_blank', 'width=400,height=700,scrollbars=yes');
    if (ventana) {
        ventana.document.write(html);
        ventana.document.close();
    }
}

function imprimirRecibo() {
    const contenido = document.getElementById('paso-confirmacion').innerHTML;
    const ventana   = window.open('', '_blank', 'width=380,height=680');
    ventana.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8">
        <title>Recibo — Salinas Original</title>
        <style>body{margin:0;padding:20px;background:white}
        @media print{button{display:none!important}}</style>
        </head><body>${contenido}</body></html>`);
    ventana.document.close();
    setTimeout(() => ventana.print(), 500);
}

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
    setTimeout(() => {
        if (typeof abrirModalPedidos === 'function') abrirModalPedidos();
    }, 500);
}
