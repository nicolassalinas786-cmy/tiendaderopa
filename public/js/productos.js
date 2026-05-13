// =============================================
// productos.js — Render, filtros, búsqueda y modal de detalle
// =============================================

let favoritosSet = new Set();

// ── Formato precio COP ────────────────────────────────────────
function formatCOP(valor) {
    return '$' + Number(valor).toLocaleString('es-CO');
}

const descripciones = {
    buzos:      'Buzo de alta calidad con tela suave y transpirable. Perfecto para el día a día con un look casual y cómodo.',
    camisas:    'Camisa confeccionada en tela premium de algodón 100%. Corte moderno que se adapta a cualquier ocasión.',
    chaquetas:  'Chaqueta con acabados de alta costura. Diseño versátil que combina con cualquier look.',
    pantalones: 'Pantalón de corte slim con tela resistente y cómoda. Ideal para looks formales o casuales.',
    accesorios: 'Accesorio de moda con materiales seleccionados. El complemento perfecto para tu outfit.',
    nuevos:     'Nueva incorporación a nuestra colección. Sé el primero en lucir las últimas tendencias.',
    promociones:'Producto en oferta por tiempo limitado. ¡Aprovecha el descuento!',
};

// ---------- GRID ----------
function renderProductos(lista) {
    const grid = document.getElementById('grid-productos');
    if (!grid) return;
    grid.innerHTML = lista.map(p => {
        const bg   = coloresCat[p.categoria] || '#f3f4f6';
        const icon = iconosCat[p.categoria]  || 'fa-tshirt';
        const badgeHTML = p.badge === 'new'
            ? '<span class="badge-new">Nuevo</span>'
            : p.badge === 'sale'
            ? `<span class="badge-sale">${p.descuento}</span>`
            : '';
        const precioHTML = p.precioAntes
            ? `<p class="mb-1"><span class="font-bold text-red-500">${formatCOP(p.precio)}</span> <span class="line-through text-gray-400 text-xs">${formatCOP(p.precioAntes)}</span></p>`
            : `<p class="font-bold text-[#4b3621] mb-1">${formatCOP(p.precio)}</p>`;
        const imgE   = (p.img||'').replace(/'/g, "\\'");
        const nomE   = p.nombre.replace(/'/g, "\\'");
        const realIdx = catalogoProductos.indexOf(p);
        const favIcon = favoritosSet.has(p.nombre)
            ? '<i class="fas fa-heart text-red-500"></i>'
            : '<i class="far fa-heart"></i>';
        // Aviso de stock bajo en tarjeta
        const stockAviso = p.stock === 0
            ? `<p class="text-xs text-red-500 font-semibold mt-1"><i class="fas fa-times-circle mr-1"></i>Sin stock</p>`
            : p.stock <= 5
            ? `<p class="text-xs text-red-500 font-semibold mt-1"><i class="fas fa-fire mr-1"></i>¡Solo quedan ${p.stock}!</p>`
            : p.stock <= 10
            ? `<p class="text-xs text-amber-500 font-medium mt-1"><i class="fas fa-exclamation-triangle mr-1"></i>Pocas unidades (${p.stock})</p>`
            : '';
        const btnAgregar = p.stock === 0
            ? `<button class="w-full bg-gray-300 text-gray-500 text-xs py-2 rounded-lg mt-1 cursor-not-allowed" disabled><i class="fas fa-ban mr-1"></i>Sin stock</button>`
            : `<button class="btn-agregar w-full bg-[#6b4f3a] text-white text-xs py-2 rounded-lg mt-1" onclick="abrirDetalle(${realIdx})"><i class="fas fa-eye mr-1"></i>Ver detalle</button>`;
        return `<div class="producto bg-white rounded-xl shadow-sm p-3 text-sm relative cursor-pointer group" data-categoria="${p.categoria}">
            <div class="relative mb-3" onclick="${p.stock > 0 ? `abrirDetalle(${realIdx})` : ''}">${badgeHTML}
                <img src="${p.img||''}" alt="${p.nombre}" class="img-producto group-hover:scale-105 transition-transform duration-300${p.stock === 0 ? ' opacity-50' : ''}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <div class="img-placeholder" style="display:none;background:${bg};"><i class="fas ${icon} text-3xl" style="color:#6b4f3a;opacity:0.5;"></i><span style="font-size:11px;color:#9ca3af;">${p.nombre}</span></div>
                <button class="absolute top-2 right-2 w-7 h-7 rounded-full bg-white/80 flex items-center justify-center text-sm hover:scale-110 transition-transform" onclick="event.stopPropagation();toggleFavTarjeta('${nomE}',this)">${favIcon}</button>
                ${p.stock <= 5 && p.stock > 0 ? `<div class="absolute bottom-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">¡Últimas!</div>` : ''}
            </div>
            <p class="font-medium text-gray-800 hover:text-[#6b4f3a] transition-colors" onclick="${p.stock > 0 ? `abrirDetalle(${realIdx})` : ''}">${p.nombre}</p>${precioHTML}${stockAviso}
            ${btnAgregar}
        </div>`;
    }).join('');
}

function filtrar(cat) {
    const lista = cat === 'todos' ? catalogoProductos : catalogoProductos.filter(p => p.categoria === cat);
    renderProductos(lista);
    document.querySelectorAll('.categoria-btn').forEach(b => {
        b.classList.remove('bg-[#6b4f3a]','text-white');
        b.classList.add('bg-white','text-gray-800');
    });
    const ba = document.getElementById('btn-' + cat);
    if (ba) { ba.classList.remove('bg-white','text-gray-800'); ba.classList.add('bg-[#6b4f3a]','text-white'); }
    document.getElementById('sin-resultados').classList.toggle('hidden', lista.length > 0);
}

// ---------- BUSCADOR ----------
function buscarProductos(query) {
    const dropdown = document.getElementById('dropdown-busqueda');
    const lista    = document.getElementById('resultados-lista');
    const vacio    = document.getElementById('resultados-vacio');
    const limpiar  = document.getElementById('btn-limpiar-busqueda');
    const q = query.trim().toLowerCase();

    if (q.length === 0) {
        dropdown.classList.add('hidden');
        limpiar.classList.add('hidden');
        renderProductos(catalogoProductos);
        filtrar('todos');
        return;
    }

    limpiar.classList.remove('hidden');
    dropdown.classList.remove('hidden');

    const encontrados = catalogoProductos.filter(p =>
        p.nombre.toLowerCase().includes(q) || p.categoria.toLowerCase().includes(q)
    );

    renderProductos(encontrados);
    document.getElementById('sin-resultados').classList.toggle('hidden', encontrados.length > 0);
    document.querySelectorAll('.categoria-btn').forEach(b => {
        b.classList.remove('bg-[#6b4f3a]','text-white');
        b.classList.add('bg-white','text-gray-800');
    });

    if (encontrados.length === 0) {
        lista.innerHTML = '';
        vacio.classList.remove('hidden');
        document.getElementById('texto-buscado').textContent = query;
        return;
    }

    vacio.classList.add('hidden');
    lista.innerHTML = encontrados.slice(0, 6).map(p => {
        const idx    = catalogoProductos.indexOf(p);
        const nombre = p.nombre.replace(new RegExp(query.replace(/[.*+?^${}()|[\]\\]/g,'\\$&'),'gi'), m => `<mark>${m}</mark>`);
        const bg     = coloresCat[p.categoria] || '#f3f4f6';
        const icon   = iconosCat[p.categoria]  || 'fa-tshirt';
        const imgHtml = p.img
            ? `<img src="${p.img}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0" onerror="this.style.display='none'">`
            : `<div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0" style="background:${bg}"><i class="fas ${icon}" style="color:#6b4f3a;font-size:14px;opacity:0.6;"></i></div>`;
        return `<div class="resultado-item" onclick="cerrarDropdown();abrirDetalle(${idx})">
            ${imgHtml}
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">${nombre}</p>
                <p class="text-xs text-[#6b4f3a] capitalize">${p.categoria} · ${formatCOP(p.precio)}</p>
            </div>
            <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
        </div>`;
    }).join('');

    if (encontrados.length > 6) {
        lista.innerHTML += `<div class="px-4 py-3 text-center text-xs text-[#6b4f3a] font-semibold bg-[#fdf8f5] cursor-pointer hover:bg-[#f5ede4]" onclick="cerrarDropdown()">
            Ver los ${encontrados.length} resultados en el catálogo
        </div>`;
    }
}

function limpiarBusqueda() {
    document.getElementById('buscador-principal').value = '';
    buscarProductos('');
}

function cerrarDropdown() {
    document.getElementById('dropdown-busqueda').classList.add('hidden');
}

// ---------- MODAL DETALLE ----------
let productoEnDetalle = null;
let cantidadDetalle   = 1;
let tallaSeleccionada = null;

function abrirDetalle(idx) {
    const p = catalogoProductos[idx];
    if (!p) return;
    productoEnDetalle = { ...p, idx };
    cantidadDetalle   = 1;
    tallaSeleccionada = null;

    document.getElementById('detalle-nombre').textContent = p.nombre;
    document.getElementById('detalle-cat').textContent    = p.categoria;
    document.getElementById('detalle-img').src            = p.img || '';
    document.getElementById('detalle-img').alt            = p.nombre;
    document.getElementById('detalle-img').style.display  = 'block';
    document.getElementById('detalle-img-placeholder').style.display = 'none';
    document.getElementById('detalle-icon').className     = 'fas ' + (iconosCat[p.categoria]||'fa-tshirt') + ' text-6xl';
    document.getElementById('detalle-cantidad').textContent = 1;
    document.getElementById('talla-error').classList.add('hidden');

    // Rating
    const ratingWrap = document.getElementById('detalle-rating-wrap');
    if (ratingWrap && typeof renderEstrellas === 'function') {
        const promedio = getPromedio(p.nombre);
        const total    = getResenas(p.nombre).length;
        if (total > 0) {
            ratingWrap.innerHTML = renderEstrellas(promedio, 'text-xs') +
                `<span class="text-xs text-gray-500 ml-1">${promedio.toFixed(1)} (${total} reseña${total !== 1 ? 's' : ''})</span>`;
        } else {
            ratingWrap.innerHTML = `<span class="text-xs text-gray-400"><i class="far fa-star mr-1"></i>Sin reseñas aún</span>`;
        }
    }
    const badge = document.getElementById('detalle-badge');
    badge.innerHTML = p.badge === 'new'
        ? '<span class="bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full">Nuevo</span>'
        : p.badge === 'sale'
        ? `<span class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">${p.descuento}</span>`
        : '';

    document.getElementById('detalle-precio-wrap').innerHTML = p.precioAntes
        ? `<span class="text-3xl font-bold text-red-500">${formatCOP(p.precio)}</span> <span class="line-through text-gray-400 text-base ml-2">${formatCOP(p.precioAntes)}</span>`
        : `<span class="text-3xl font-bold text-[#4b3621]">${formatCOP(p.precio)}</span>`;

    document.getElementById('detalle-desc').textContent = p.desc || descripciones[p.categoria] || '';

    const dot = document.getElementById('detalle-stock-dot');
    const txt = document.getElementById('detalle-stock-txt');
    if (p.stock > 10)      { dot.className='w-2 h-2 rounded-full bg-green-500'; txt.textContent='En stock ('+p.stock+' disponibles)'; }
    else if (p.stock > 0)  { dot.className='w-2 h-2 rounded-full bg-amber-500'; txt.textContent='Pocas unidades ('+p.stock+' disponibles)'; }
    else                   { dot.className='w-2 h-2 rounded-full bg-red-500';   txt.textContent='Sin stock'; }

    const favBtn = document.getElementById('btn-fav-detalle');
    if (favoritosSet.has(p.nombre)) {
        favBtn.innerHTML = '<i class="fas fa-heart text-red-500"></i>';
        favBtn.classList.add('border-red-400');
    } else {
        favBtn.innerHTML = '<i class="fas fa-heart"></i>';
        favBtn.classList.remove('border-red-400');
    }

    document.querySelectorAll('.talla-btn').forEach(b => b.classList.remove('seleccionada'));

    // Cargar reseñas
    if (typeof renderResenas === 'function') {
        estrellasSeleccionadas = 0;
        renderResenas(p.nombre);
    }

    const modal = document.getElementById('modal-detalle');
    modal.classList.remove('hidden');
    setTimeout(() => modal.classList.add('abierto'), 10);
    document.body.style.overflow = 'hidden';
}

function cerrarDetalle() {
    const modal = document.getElementById('modal-detalle');
    modal.classList.remove('abierto');
    setTimeout(() => modal.classList.add('hidden'), 300);
    document.body.style.overflow = '';
}

function seleccionarTalla(btn) {
    document.querySelectorAll('.talla-btn').forEach(b => b.classList.remove('seleccionada'));
    btn.classList.add('seleccionada');
    tallaSeleccionada = btn.textContent.trim();
    document.getElementById('talla-error').classList.add('hidden');
}

function cambiarCantidadDetalle(delta) {
    cantidadDetalle = Math.max(1, cantidadDetalle + delta);
    if (productoEnDetalle && cantidadDetalle > productoEnDetalle.stock)
        cantidadDetalle = productoEnDetalle.stock;
    document.getElementById('detalle-cantidad').textContent = cantidadDetalle;
}

function agregarDesdeDetalle() {
    if (!tallaSeleccionada) {
        document.getElementById('talla-error').classList.remove('hidden');
        return;
    }
    const p = productoEnDetalle;
    const nombreConTalla = p.nombre + ' (' + tallaSeleccionada + ')';
    const ex = carrito.find(i => i.nombre === nombreConTalla);
    if (ex) ex.cantidad += cantidadDetalle;
    else carrito.push({ nombre: nombreConTalla, precio: p.precio, imagen: p.img || '', cantidad: cantidadDetalle });
    renderCarrito();
    cerrarDetalle();
    setTimeout(() => abrirCarrito(), 350);
}

function toggleFavoritoDetalle() {
    const p   = productoEnDetalle;
    const btn = document.getElementById('btn-fav-detalle');
    if (favoritosSet.has(p.nombre)) {
        favoritosSet.delete(p.nombre);
        btn.innerHTML = '<i class="fas fa-heart"></i>';
        btn.classList.remove('border-red-400', 'text-red-400');
    } else {
        favoritosSet.add(p.nombre);
        btn.innerHTML = '<i class="fas fa-heart text-red-500"></i>';
        btn.classList.add('border-red-400');
    }
    renderProductos(catalogoProductos);
}

function toggleFavTarjeta(nombre, btn) {
    if (favoritosSet.has(nombre)) {
        favoritosSet.delete(nombre);
        btn.innerHTML = '<i class="far fa-heart"></i>';
    } else {
        favoritosSet.add(nombre);
        btn.innerHTML = '<i class="fas fa-heart text-red-500"></i>';
    }
}
