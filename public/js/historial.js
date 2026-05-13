// =============================================
// historial.js — Historial de compras del cliente
// =============================================

// Cargar historial desde localStorage al iniciar
let historialCompras = JSON.parse(localStorage.getItem('salinas_historial') || '[]');

// ── Guardar un pedido nuevo ───────────────────────────────────
function guardarPedidoEnHistorial(referencia, items, total, metodo) {
    const pedido = {
        id:        referencia,
        fecha:     new Date().toLocaleString('es-CO', {
                       day:'2-digit', month:'2-digit', year:'numeric',
                       hour:'2-digit', minute:'2-digit'
                   }),
        fechaISO:  new Date().toISOString(),
        items:     items.map(i => ({ ...i })),
        total:     total,
        metodo:    metodo,
        estado:    'confirmado',
    };
    historialCompras.unshift(pedido); // más reciente primero
    localStorage.setItem('salinas_historial', JSON.stringify(historialCompras));
}

// ── Abrir modal de historial ──────────────────────────────────
function abrirHistorial() {
    historialCompras = JSON.parse(localStorage.getItem('salinas_historial') || '[]');
    renderHistorial();
    const modal = document.getElementById('modal-historial');
    modal.classList.remove('hidden');
    setTimeout(() => modal.classList.add('hist-visible'), 10);
}

function cerrarHistorial() {
    const modal = document.getElementById('modal-historial');
    modal.classList.remove('hist-visible');
    setTimeout(() => modal.classList.add('hidden'), 300);
}

// ── Renderizar historial ──────────────────────────────────────
function renderHistorial() {
    const contenedor = document.getElementById('historial-lista');
    const vacio      = document.getElementById('historial-vacio');
    const contador   = document.getElementById('historial-count');

    if (!contenedor) return;

    contador.textContent = historialCompras.length + ' pedido' + (historialCompras.length !== 1 ? 's' : '');

    if (historialCompras.length === 0) {
        contenedor.classList.add('hidden');
        vacio.classList.remove('hidden');
        return;
    }

    contenedor.classList.remove('hidden');
    vacio.classList.add('hidden');

    const estadoColor = {
        confirmado: 'bg-green-100 text-green-700',
        enviado:    'bg-blue-100 text-blue-700',
        entregado:  'bg-emerald-100 text-emerald-700',
        cancelado:  'bg-red-100 text-red-700',
    };
    const estadoIcon = {
        confirmado: 'fa-check-circle text-green-500',
        enviado:    'fa-truck text-blue-500',
        entregado:  'fa-box-open text-emerald-500',
        cancelado:  'fa-times-circle text-red-500',
    };
    const metodoBadge = {
        'Nequi':        { bg:'#6c0eb5', color:'white', letra:'N' },
        'Bancolombia':  { bg:'#fdda00', color:'#1a1a1a', letra:'B' },
    };

    contenedor.innerHTML = historialCompras.map((p, idx) => {
        const mb = metodoBadge[p.metodo] || { bg:'#6b4f3a', color:'white', letra:'$' };
        const ec = estadoColor[p.estado] || 'bg-gray-100 text-gray-600';
        const ei = estadoIcon[p.estado]  || 'fa-box text-gray-400';

        return `
        <div class="border border-gray-100 rounded-xl overflow-hidden hover:border-[#e8d8c3] transition-colors">
            <!-- Cabecera del pedido -->
            <div class="flex items-center justify-between px-4 py-3 bg-[#fdf8f5] border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <i class="fas ${ei} text-lg"></i>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">${p.id}</p>
                        <p class="text-xs text-gray-400">${p.fecha}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-black flex-shrink-0"
                         style="background:${mb.bg};color:${mb.color}">${mb.letra}</div>
                    <span class="badge-estado ${ec} text-xs">${p.estado}</span>
                </div>
            </div>

            <!-- Productos del pedido -->
            <div class="px-4 py-3">
                <div class="space-y-2 mb-3">
                    ${p.items.map(i => `
                    <div class="flex items-center gap-3">
                        <img src="${i.imagen || ''}" class="w-10 h-10 rounded-lg object-cover bg-gray-100 flex-shrink-0"
                             onerror="this.style.background='#e8d8c3'">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">${i.nombre}</p>
                            <p class="text-xs text-gray-400">x${i.cantidad} · $${(i.precio * i.cantidad).toFixed(2)}</p>
                        </div>
                    </div>`).join('')}
                </div>

                <!-- Total y acciones -->
                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                    <div>
                        <span class="text-xs text-gray-400">Total pagado</span>
                        <p class="font-bold text-[#4b3621]">$${p.total.toFixed(2)}</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="solicitarDevolucionDesdeHistorial('${p.id}')"
                                class="text-xs border border-gray-200 text-gray-500 px-3 py-1.5 rounded-lg hover:border-[#6b4f3a] hover:text-[#6b4f3a] transition-colors">
                            <i class="fas fa-undo mr-1"></i>Devolver
                        </button>
                        <button onclick="recomprar(${idx})"
                                class="text-xs bg-[#4b3621] text-white px-3 py-1.5 rounded-lg hover:bg-[#3b2512] transition-colors">
                            <i class="fas fa-redo mr-1"></i>Volver a pedir
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
    }).join('');
}

// ── Recomprar: agrega los mismos productos al carrito ─────────
function recomprar(idx) {
    const pedido = historialCompras[idx];
    if (!pedido) return;
    pedido.items.forEach(item => {
        const ex = carrito.find(i => i.nombre === item.nombre);
        if (ex) ex.cantidad += item.cantidad;
        else carrito.push({ ...item });
    });
    renderCarrito();
    cerrarHistorial();
    setTimeout(() => abrirCarrito(), 300);
    mostrarToast('Productos agregados al carrito', 'exito');
}

// ── Ir a devoluciones con el pedido prellenado ────────────────
function solicitarDevolucionDesdeHistorial(idPedido) {
    cerrarHistorial();
    window.location.href = 'devoluciones.php?pedido=' + encodeURIComponent(idPedido);
}
