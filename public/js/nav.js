// ============================================================
// public/js/nav.js
// Navegación del navbar — Inicio, Catálogo, Mis pedidos,
// Favoritos, Ofertas
// ============================================================

// Secciones que pueden estar visibles dentro de vista-tienda
const SECCIONES_EXTRA = ['seccion-catalogo', 'seccion-favoritos'];

// Elementos que pertenecen al "inicio" (hero, categorías, grid principal, beneficios)
const SECCIONES_INICIO = [
    '.seccion-hero',
    '.seccion-categorias',
    '.seccion-productos',
    '.seccion-beneficios',
];

// ── Marcar link activo ────────────────────────────────────────
function marcarNavActivo(id) {
    document.querySelectorAll('.nav-link').forEach(a => {
        a.classList.remove('font-semibold', 'text-black', 'border-b-2', 'border-[#6b4f3a]');
        a.classList.add('text-gray-600');
    });
    const el = document.getElementById('nav-' + id);
    if (el) {
        el.classList.add('font-semibold', 'text-black', 'border-b-2', 'border-[#6b4f3a]');
        el.classList.remove('text-gray-600');
    }
}

// ── Ocultar/mostrar secciones extra ──────────────────────────
function ocultarSeccionesExtra() {
    SECCIONES_EXTRA.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
}

function mostrarSeccionesInicio() {
    // Mostrar hero, categorías, grid, beneficios
    const hero       = document.querySelector('.seccion-hero');
    const cats       = document.querySelector('.seccion-categorias');
    const prods      = document.querySelector('.seccion-productos');
    const beneficios = document.querySelector('.seccion-beneficios');
    [hero, cats, prods, beneficios].forEach(el => { if (el) el.classList.remove('hidden'); });
}

function ocultarSeccionesInicio() {
    const hero       = document.querySelector('.seccion-hero');
    const cats       = document.querySelector('.seccion-categorias');
    const prods      = document.querySelector('.seccion-productos');
    const beneficios = document.querySelector('.seccion-beneficios');
    [hero, cats, prods, beneficios].forEach(el => { if (el) el.classList.add('hidden'); });
}

// ── Función principal de navegación ──────────────────────────
function navegar(seccion) {
    marcarNavActivo(seccion);

    switch (seccion) {

        case 'inicio':
            ocultarSeccionesExtra();
            mostrarSeccionesInicio();
            filtrar('todos');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            break;

        case 'catalogo':
            ocultarSeccionesExtra();
            ocultarSeccionesInicio();
            renderCatalogo();
            document.getElementById('seccion-catalogo').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            break;

        case 'pedidos':
            abrirModalPedidos();
            // No cambia la sección visible, solo abre el modal
            marcarNavActivo('pedidos');
            break;

        case 'favoritos':
            ocultarSeccionesExtra();
            ocultarSeccionesInicio();
            renderFavoritos();
            document.getElementById('seccion-favoritos').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            break;

        case 'ofertas':
            ocultarSeccionesExtra();
            mostrarSeccionesInicio();
            filtrar('promociones');
            // Scroll suave a la sección de productos
            setTimeout(() => {
                const el = document.querySelector('.seccion-productos');
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            }, 100);
            break;
    }
}

// ── Catálogo por categorías ───────────────────────────────────
function renderCatalogo() {
    const categorias = ['buzos', 'camisas', 'chaquetas', 'pantalones', 'accesorios'];

    categorias.forEach(cat => {
        const lista = catalogoProductos.filter(p => p.categoria === cat);
        const grid  = document.getElementById('cat-grid-' + cat);
        const count = document.querySelector('.cat-count-' + cat);
        if (count) count.textContent = lista.length + ' productos';
        if (!grid) return;

        grid.innerHTML = lista.map(p => {
            const idx      = catalogoProductos.indexOf(p);
            const bg       = coloresCat[p.categoria] || '#f3f4f6';
            const icon     = iconosCat[p.categoria]  || 'fa-tshirt';
            const badgeHTML = p.badge === 'new'
                ? '<span class="badge-new">Nuevo</span>'
                : p.badge === 'sale'
                ? `<span class="badge-sale">${p.descuento}</span>`
                : '';
            const precioHTML = p.precioAntes
                ? `<p class="mb-1"><span class="font-bold text-red-500">$${p.precio}.00</span> <span class="line-through text-gray-400 text-xs">$${p.precioAntes}.00</span></p>`
                : `<p class="font-bold text-[#4b3621] mb-1">$${p.precio}.00</p>`;
            const favIcon = favoritosSet.has(p.nombre)
                ? '<i class="fas fa-heart text-red-500"></i>'
                : '<i class="far fa-heart"></i>';
            const nomE = p.nombre.replace(/'/g, "\\'");
            return `<div class="producto bg-white rounded-xl shadow-sm p-3 text-sm relative cursor-pointer group" data-categoria="${p.categoria}">
                <div class="relative mb-3" onclick="abrirDetalle(${idx})">${badgeHTML}
                    <img src="${p.img||''}" alt="${p.nombre}" class="img-producto group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="img-placeholder" style="display:none;background:${bg};"><i class="fas ${icon} text-3xl" style="color:#6b4f3a;opacity:0.5;"></i><span style="font-size:11px;color:#9ca3af;">${p.nombre}</span></div>
                    <button class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/80 flex items-center justify-center text-sm hover:scale-110 transition-transform" onclick="event.stopPropagation();toggleFavTarjeta('${nomE}',this)">${favIcon}</button>
                </div>
                <p class="font-medium text-gray-800 hover:text-[#6b4f3a] transition-colors" onclick="abrirDetalle(${idx})">${p.nombre}</p>
                ${precioHTML}
                <button class="btn-agregar w-full bg-[#6b4f3a] text-white text-xs py-2 rounded-lg mt-1" onclick="abrirDetalle(${idx})"><i class="fas fa-eye mr-1"></i>Ver detalle</button>
            </div>`;
        }).join('');
    });
}

// ── Favoritos ─────────────────────────────────────────────────
function renderFavoritos() {
    const grid  = document.getElementById('grid-favoritos');
    const vacio = document.getElementById('favoritos-vacio');
    const lista = catalogoProductos.filter(p => favoritosSet.has(p.nombre));

    if (lista.length === 0) {
        grid.innerHTML = '';
        grid.classList.add('hidden');
        vacio.classList.remove('hidden');
        return;
    }

    grid.classList.remove('hidden');
    vacio.classList.add('hidden');

    grid.innerHTML = lista.map(p => {
        const idx      = catalogoProductos.indexOf(p);
        const bg       = coloresCat[p.categoria] || '#f3f4f6';
        const icon     = iconosCat[p.categoria]  || 'fa-tshirt';
        const badgeHTML = p.badge === 'new'
            ? '<span class="badge-new">Nuevo</span>'
            : p.badge === 'sale'
            ? `<span class="badge-sale">${p.descuento}</span>`
            : '';
        const precioHTML = p.precioAntes
            ? `<p class="mb-1"><span class="font-bold text-red-500">$${p.precio}.00</span> <span class="line-through text-gray-400 text-xs">$${p.precioAntes}.00</span></p>`
            : `<p class="font-bold text-[#4b3621] mb-1">$${p.precio}.00</p>`;
        const nomE = p.nombre.replace(/'/g, "\\'");
        return `<div class="producto bg-white rounded-xl shadow-sm p-3 text-sm relative cursor-pointer group" data-categoria="${p.categoria}">
            <div class="relative mb-3" onclick="abrirDetalle(${idx})">${badgeHTML}
                <img src="${p.img||''}" alt="${p.nombre}" class="img-producto group-hover:scale-105 transition-transform duration-300" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="img-placeholder" style="display:none;background:${bg};"><i class="fas ${icon} text-3xl" style="color:#6b4f3a;opacity:0.5;"></i><span style="font-size:11px;color:#9ca3af;">${p.nombre}</span></div>
                <button class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/80 flex items-center justify-center text-sm hover:scale-110 transition-transform text-red-500" onclick="event.stopPropagation();quitarFavoritoYRender('${nomE}',this)"><i class="fas fa-heart"></i></button>
            </div>
            <p class="font-medium text-gray-800 hover:text-[#6b4f3a] transition-colors" onclick="abrirDetalle(${idx})">${p.nombre}</p>
            ${precioHTML}
            <button class="btn-agregar w-full bg-[#6b4f3a] text-white text-xs py-2 rounded-lg mt-1" onclick="abrirDetalle(${idx})"><i class="fas fa-eye mr-1"></i>Ver detalle</button>
        </div>`;
    }).join('');
}

function quitarFavoritoYRender(nombre) {
    favoritosSet.delete(nombre);
    renderFavoritos();
}

// ── Modal Mis Pedidos ─────────────────────────────────────────
function abrirModalPedidos() {
    const modal     = document.getElementById('modal-pedidos');
    const contenido = document.getElementById('pedidos-contenido');
    modal.classList.remove('hidden');

    // Combinar pedidos del historial local (compras reales) con los demo
    const historial = JSON.parse(localStorage.getItem('salinas_historial') || '[]');

    // Convertir historial al formato de pedidosData
    const pedidosLocales = historial.map(h => ({
        id:        h.id,
        cliente:   (usuarioActual && usuarioActual.nombre) ? usuarioActual.nombre : 'Tú',
        fecha:     h.fecha,
        productos: h.items.map(i => i.nombre).join(', '),
        total:     '$' + h.total.toFixed(2),
        estado:    h.estado || 'pendiente',
        esLocal:   true,
    }));

    // Pedidos locales primero (más recientes), luego los demo
    const todos = [...pedidosLocales, ...pedidosData];

    if (todos.length === 0) {
        contenido.innerHTML = `
            <div class="text-center py-12 text-gray-400">
                <i class="fas fa-box-open text-5xl text-gray-200 mb-4 block"></i>
                <p class="font-medium">No tienes pedidos aún</p>
                <p class="text-sm mt-1">Cuando realices una compra aparecerá aquí</p>
            </div>`;
        return;
    }

    const colorMap = {
        entregado:   'bg-green-100 text-green-700',
        'en camino': 'bg-blue-100 text-blue-700',
        pendiente:   'bg-amber-100 text-amber-700',
        procesando:  'bg-purple-100 text-purple-700',
        cancelado:   'bg-red-100 text-red-700',
        confirmado:  'bg-green-100 text-green-700',
    };
    const iconMap = {
        entregado:   'fa-check-circle text-green-500',
        'en camino': 'fa-truck text-blue-500',
        pendiente:   'fa-clock text-amber-500',
        procesando:  'fa-spinner text-purple-500',
        cancelado:   'fa-times-circle text-red-500',
        confirmado:  'fa-check-circle text-green-500',
    };

    contenido.innerHTML = todos.map(p => {
        const color = colorMap[p.estado] || 'bg-gray-100 text-gray-600';
        const icon  = iconMap[p.estado]  || 'fa-box text-gray-400';
        const esNuevo = p.esLocal ? '<span class="text-xs bg-[#4b3621] text-white px-2 py-0.5 rounded-full ml-2">Nuevo</span>' : '';
        return `
        <div class="border ${p.esLocal ? 'border-[#6b4f3a]' : 'border-gray-100'} rounded-xl p-4 mb-3 hover:border-[#e8d8c3] transition-colors ${p.esLocal ? 'bg-[#fdf8f5]' : ''}">
            <div class="flex items-start justify-between mb-2">
                <div class="flex items-center gap-2">
                    <i class="fas ${icon} text-lg"></i>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">${p.id}${esNuevo}</p>
                        <p class="text-xs text-gray-400">${p.fecha}</p>
                    </div>
                </div>
                <span class="badge-estado ${color} text-xs px-3 py-1 rounded-full font-semibold">${p.estado}</span>
            </div>
            <p class="text-sm text-gray-600 mb-2 truncate"><i class="fas fa-box text-gray-300 mr-1"></i>${p.productos}</p>
            <div class="flex items-center justify-between">
                <p class="font-bold text-[#4b3621]">${p.total}</p>
                <p class="text-xs text-gray-400">${p.cliente}</p>
            </div>
        </div>`;
    }).join('');
}

function cerrarModalPedidos() {
    document.getElementById('modal-pedidos').classList.add('hidden');
    marcarNavActivo('inicio');
}

// Cerrar modal al hacer clic en el fondo
document.getElementById('modal-pedidos').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalPedidos();
});
