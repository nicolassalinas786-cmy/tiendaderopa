// =============================================
// carrito.js — Lógica del carrito de compras
// =============================================

let carrito = [];

function cop(valor) {
    return '$' + Number(valor).toLocaleString('es-CO');
}

function abrirCarrito() {
    document.getElementById('carrito-panel').classList.add('abierto');
    const o = document.getElementById('overlay');
    o.classList.remove('hidden');
    setTimeout(() => o.classList.remove('opacity-0'), 10);
}

function cerrarCarrito() {
    document.getElementById('carrito-panel').classList.remove('abierto');
    const o = document.getElementById('overlay');
    o.classList.add('opacity-0');
    setTimeout(() => o.classList.add('hidden'), 300);
}

function agregarAlCarrito(btn, nombre, precio, imagen) {
    const ex = carrito.find(i => i.nombre === nombre);
    if (ex) ex.cantidad++;
    else carrito.push({ nombre, precio, imagen, cantidad: 1 });
    btn.innerHTML = '<i class="fas fa-check mr-1"></i>Agregado';
    btn.classList.add('bg-green-600');
    btn.classList.remove('bg-[#6b4f3a]');
    setTimeout(() => {
        btn.innerHTML = '<i class="fas fa-plus mr-1"></i>Agregar';
        btn.classList.remove('bg-green-600');
        btn.classList.add('bg-[#6b4f3a]');
    }, 1200);
    renderCarrito();
    abrirCarrito();
}

function cambiarCantidad(n, d) {
    const i = carrito.find(x => x.nombre === n);
    if (!i) return;
    i.cantidad += d;
    if (i.cantidad <= 0) carrito = carrito.filter(x => x.nombre !== n);
    renderCarrito();
}

function eliminarItem(n) {
    carrito = carrito.filter(i => i.nombre !== n);
    renderCarrito();
}

function renderCarrito() {
    const c   = document.getElementById('carrito-items');
    const v   = document.getElementById('carrito-vacio');
    const f   = document.getElementById('carrito-footer');
    const cnt = document.getElementById('carrito-contador');
    const ti  = carrito.reduce((s, i) => s + i.cantidad, 0);
    const tp  = carrito.reduce((s, i) => s + i.precio * i.cantidad, 0);

    cnt.classList.toggle('hidden', ti === 0);
    if (ti > 0) cnt.textContent = ti;

    if (carrito.length === 0) {
        c.classList.add('hidden');
        v.classList.remove('hidden');
        f.classList.add('hidden');
        return;
    }

    c.classList.remove('hidden');
    v.classList.add('hidden');
    f.classList.remove('hidden');

    c.innerHTML = carrito.map(item => `
        <div class="flex gap-3 items-start">
            <img src="${item.imagen}" class="w-14 h-14 object-cover rounded-lg flex-shrink-0 bg-gray-100" onerror="this.style.background='#e8d8c3'">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">${item.nombre}</p>
                <p class="text-[#6b4f3a] font-semibold text-sm">${cop(item.precio * item.cantidad)}</p>
                <div class="flex items-center gap-2 mt-1">
                    <button onclick="cambiarCantidad('${item.nombre}',-1)" class="w-6 h-6 rounded-full border flex items-center justify-center text-gray-500 hover:bg-gray-100 text-xs">−</button>
                    <span class="text-sm font-medium">${item.cantidad}</span>
                    <button onclick="cambiarCantidad('${item.nombre}',1)" class="w-6 h-6 rounded-full border flex items-center justify-center text-gray-500 hover:bg-gray-100 text-xs">+</button>
                </div>
            </div>
            <button onclick="eliminarItem('${item.nombre}')" class="text-gray-300 hover:text-red-400 text-sm mt-1"><i class="fas fa-trash"></i></button>
        </div>`).join('');

    document.getElementById('subtotal').textContent = cop(tp);
    document.getElementById('total').textContent    = cop(tp);
}
