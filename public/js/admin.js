// =============================================
// admin.js — Panel de administración
// =============================================

const titulos = {
    dashboard: ['Dashboard', 'Resumen general de la tienda'],
    productos:  ['Productos', 'Gestionar catálogo'],
    pedidos:    ['Pedidos', 'Historial de compras'],
    usuarios:   ['Usuarios', 'Clientes registrados'],
    reportes:   ['Reportes de ventas', 'Análisis y estadísticas'],
};

function cambiarPanel(panel) {
    document.querySelectorAll('.admin-panel').forEach(p => p.classList.remove('activo'));
    document.querySelectorAll('.admin-nav-item').forEach(n => n.classList.remove('activo'));
    document.getElementById('panel-' + panel).classList.add('activo');
    document.querySelectorAll('.admin-nav-item').forEach(n => {
        if (n.textContent.trim().toLowerCase().includes(panel.substring(0, 4).toLowerCase()))
            n.classList.add('activo');
    });
    document.getElementById('admin-titulo').textContent    = titulos[panel][0];
    document.getElementById('admin-subtitulo').textContent = titulos[panel][1];

    // Cargar reportes al abrir el panel
    if (panel === 'reportes') {
        renderReporte(periodoActual);
    }
}

function cargarAdmin() {
    document.getElementById('admin-fecha').textContent     = new Date().toLocaleDateString('es-CO', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    document.getElementById('stat-prods').textContent      = catalogoProductos.length;
    document.getElementById('stat-pedidos').textContent    = pedidosData.length;
    document.getElementById('stat-usuarios').textContent   = usuariosRegistrados.length;
    renderTablaProductos();
    renderTablaPedidosDash();
    renderTablaPedidosFull();
    renderTablaUsuarios();
    document.getElementById('btn-ir-admin').classList.remove('hidden');
    mostrarAlertasStock();
}

function mostrarAlertasStock() {
    const sinStock   = catalogoProductos.filter(p => p.stock === 0);
    const stockBajo  = catalogoProductos.filter(p => p.stock > 0 && p.stock <= 5);
    const contenedor = document.getElementById('alertas-stock');
    if (!contenedor) return;

    if (sinStock.length === 0 && stockBajo.length === 0) {
        contenedor.classList.add('hidden');
        return;
    }

    contenedor.classList.remove('hidden');
    let html = '';

    if (sinStock.length > 0) {
        html += `<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-3">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-times-circle text-red-500"></i>
                <p class="font-bold text-red-700 text-sm">Sin stock (${sinStock.length} producto${sinStock.length > 1 ? 's' : ''})</p>
            </div>
            <div class="flex flex-wrap gap-2">
                ${sinStock.map(p => `<span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-lg font-medium">${p.nombre}</span>`).join('')}
            </div>
        </div>`;
    }

    if (stockBajo.length > 0) {
        html += `<div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-exclamation-triangle text-amber-500"></i>
                <p class="font-bold text-amber-700 text-sm">Stock bajo (${stockBajo.length} producto${stockBajo.length > 1 ? 's' : ''})</p>
            </div>
            <div class="flex flex-wrap gap-2">
                ${stockBajo.map(p => `<span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-lg font-medium">${p.nombre} — ${p.stock} ud</span>`).join('')}
            </div>
        </div>`;
    }

    contenedor.innerHTML = html;
}

// ---------- PRODUCTOS ----------
function renderTablaProductos(lista) {
    const data = lista !== undefined ? lista : catalogoProductos;
    document.getElementById('conteo-prods').textContent = data.length + ' productos';
    document.getElementById('tabla-productos').innerHTML = data.map((p, i) => {
        const idx = lista !== undefined ? catalogoProductos.indexOf(p) : i;
        const sc  = p.stock > 10 ? 'text-green-600' : p.stock > 5 ? 'text-amber-600' : 'text-red-500';
        return `<tr>
            <td><div class="flex items-center gap-3">
                <img src="${p.img}" onerror="this.style.background='#e8d8c3'" class="w-10 h-10 rounded-lg object-cover bg-gray-100">
                <p class="font-medium">${p.nombre}</p>
            </div></td>
            <td><span class="badge-estado bg-[#fdf8f5] text-[#6b4f3a]">${p.categoria}</span></td>
            <td class="font-semibold">$${p.precio}.00</td>
            <td class="font-semibold ${sc}">${p.stock} ud</td>
            <td><div class="flex gap-2">
                <button onclick="editarProducto(${idx})" class="text-xs bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg hover:bg-blue-100 font-medium"><i class="fas fa-edit mr-1"></i>Editar</button>
                <button onclick="eliminarProducto(${idx})" class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 font-medium"><i class="fas fa-trash mr-1"></i>Eliminar</button>
            </div></td>
        </tr>`;
    }).join('');
}

function filtrarTablaProductos() {
    const q = document.getElementById('buscar-producto').value.toLowerCase();
    renderTablaProductos(catalogoProductos.filter(p =>
        p.nombre.toLowerCase().includes(q) || p.categoria.toLowerCase().includes(q)
    ));
}

function abrirModalProducto(idx) {
    editandoIdx = idx !== undefined ? idx : null;
    document.getElementById('modal-prod-titulo').textContent = idx !== undefined ? 'Editar producto' : 'Nuevo producto';
    if (idx !== undefined) {
        const p = catalogoProductos[idx];
        document.getElementById('mp-nombre').value    = p.nombre;
        document.getElementById('mp-precio').value    = p.precio;
        document.getElementById('mp-categoria').value = p.categoria;
        document.getElementById('mp-stock').value     = p.stock;
        document.getElementById('mp-img').value       = p.img || '';
        document.getElementById('mp-desc').value      = p.desc || '';
    } else {
        ['mp-nombre','mp-precio','mp-stock','mp-img','mp-desc'].forEach(id => document.getElementById(id).value = '');
        document.getElementById('mp-categoria').value = 'buzos';
    }
    document.getElementById('modal-producto').classList.remove('hidden');
}

function cerrarModalProducto() {
    document.getElementById('modal-producto').classList.add('hidden');
}

function guardarProducto() {
    const nombre = document.getElementById('mp-nombre').value.trim();
    const precio = parseInt(document.getElementById('mp-precio').value);
    if (!nombre || !precio) { alert('Nombre y precio son obligatorios.'); return; }
    const prod = {
        nombre, precio,
        categoria: document.getElementById('mp-categoria').value,
        stock:     parseInt(document.getElementById('mp-stock').value) || 0,
        img:       document.getElementById('mp-img').value.trim(),
        desc:      document.getElementById('mp-desc').value.trim()
    };
    if (editandoIdx !== null) catalogoProductos[editandoIdx] = { ...catalogoProductos[editandoIdx], ...prod };
    else catalogoProductos.push(prod);
    cerrarModalProducto();
    renderTablaProductos();
    document.getElementById('stat-prods').textContent = catalogoProductos.length;
}

function editarProducto(idx)  { abrirModalProducto(idx); }

function eliminarProducto(idx) {
    if (!confirm('¿Eliminar "' + catalogoProductos[idx].nombre + '"?')) return;
    catalogoProductos.splice(idx, 1);
    renderTablaProductos();
    document.getElementById('stat-prods').textContent = catalogoProductos.length;
}

// ---------- PEDIDOS ----------
function renderTablaPedidosDash() {
    document.getElementById('tabla-pedidos-dash').innerHTML = pedidosData.slice(0, 5).map(p => `<tr>
        <td class="font-mono text-xs font-bold text-[#6b4f3a]">${p.id}</td>
        <td class="font-medium">${p.cliente}</td>
        <td class="text-gray-500 text-xs">${p.productos}</td>
        <td class="font-bold">${p.total}</td>
        <td><span class="badge-estado ${estadoColors[p.estado]||'bg-gray-100 text-gray-600'}">${p.estado}</span></td>
    </tr>`).join('');
}

function renderTablaPedidosFull() {
    document.getElementById('tabla-pedidos-full').innerHTML = pedidosData.map(p => `<tr>
        <td class="font-mono text-xs font-bold text-[#6b4f3a]">${p.id}</td>
        <td class="font-medium">${p.cliente}</td>
        <td class="text-gray-500 text-xs">${p.fecha}</td>
        <td class="text-gray-500 text-xs max-w-[180px] truncate">${p.productos}</td>
        <td class="font-bold">${p.total}</td>
        <td><span class="badge-estado ${estadoColors[p.estado]||'bg-gray-100 text-gray-600'}">${p.estado}</span></td>
        <td><select onchange="cambiarEstado(this,'${p.id}')" class="text-xs border border-gray-200 rounded-lg px-2 py-1 outline-none bg-white">
            <option value="pendiente"  ${p.estado==='pendiente' ?'selected':''}>Pendiente</option>
            <option value="procesando" ${p.estado==='procesando'?'selected':''}>Procesando</option>
            <option value="en camino"  ${p.estado==='en camino' ?'selected':''}>En camino</option>
            <option value="entregado"  ${p.estado==='entregado' ?'selected':''}>Entregado</option>
        </select></td>
    </tr>`).join('');
}

function cambiarEstado(sel, id) {
    const p = pedidosData.find(x => x.id === id);
    if (p) { p.estado = sel.value; renderTablaPedidosDash(); renderTablaPedidosFull(); }
}

// ---------- USUARIOS ----------
function renderTablaUsuarios() {
    document.getElementById('tabla-usuarios').innerHTML = usuariosRegistrados.map(u => `<tr>
        <td><div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-[#e8d8c3] rounded-full flex items-center justify-center text-[#6b4f3a] font-bold text-sm">${u.nombre.charAt(0)}</div>
            <p class="font-medium">${u.nombre}</p>
        </div></td>
        <td class="text-gray-500 text-xs">${u.correo}</td>
        <td class="text-gray-500 text-xs">${u.telefono}</td>
        <td class="text-gray-500 text-xs">${u.ciudad}</td>
        <td class="text-gray-500 text-xs">${u.fecha}</td>
        <td><span class="badge-estado bg-blue-100 text-blue-700">${u.rol}</span></td>
    </tr>`).join('');
}

// =============================================
// REPORTES DE VENTAS
// =============================================

const reporteData = {
    semana: {
        label: 'Ingresos diarios (esta semana)',
        barras: [
            { l:'Lun', v:320 }, { l:'Mar', v:540 }, { l:'Mié', v:210 },
            { l:'Jue', v:680 }, { l:'Vie', v:490 }, { l:'Sáb', v:820 }, { l:'Dom', v:380 }
        ],
        ingresos: 3440, pedidos: 8, entregados: 3,
    },
    mes: {
        label: 'Ingresos semanales (este mes)',
        barras: [
            { l:'Sem 1', v:1240 }, { l:'Sem 2', v:1890 }, { l:'Sem 3', v:1560 }, { l:'Sem 4', v:2100 }
        ],
        ingresos: 6790, pedidos: 24, entregados: 18,
    },
    trimestre: {
        label: 'Ingresos mensuales (trimestre)',
        barras: [
            { l:'Feb', v:4200 }, { l:'Mar', v:5800 }, { l:'Abr', v:6790 }
        ],
        ingresos: 16790, pedidos: 68, entregados: 52,
    },
    anio: {
        label: 'Ingresos mensuales (2024)',
        barras: [
            { l:'Ene', v:3100 }, { l:'Feb', v:4200 }, { l:'Mar', v:5800 },
            { l:'Abr', v:6790 }, { l:'May', v:5200 }, { l:'Jun', v:4800 },
            { l:'Jul', v:6100 }, { l:'Ago', v:7200 }, { l:'Sep', v:5900 },
            { l:'Oct', v:8100 }, { l:'Nov', v:9200 }, { l:'Dic', v:11400 }
        ],
        ingresos: 77790, pedidos: 312, entregados: 280,
    }
};

const categoriaVentas = [
    { nombre:'Buzos',      pct:28, color:'#6b4f3a' },
    { nombre:'Chaquetas',  pct:22, color:'#9b7558' },
    { nombre:'Camisas',    pct:18, color:'#c9a98a' },
    { nombre:'Pantalones', pct:16, color:'#e8d8c3' },
    { nombre:'Accesorios', pct:10, color:'#4b3621' },
    { nombre:'Otros',      pct:6,  color:'#d1d5db' },
];

const topProductos = [
    { nombre:'Buzo Oversized Negro',  unidades:34, ingresos:2890 },
    { nombre:'Blazer Azul Marino',    unidades:26, ingresos:4394 },
    { nombre:'Jean Slim Azul',        unidades:20, ingresos:1780 },
    { nombre:'Chaqueta Cuero Negro',  unidades:12, ingresos:2988 },
    { nombre:'Reloj Clásico Dorado',  unidades:10, ingresos:1990 },
];

let periodoActual = 'semana';

function filtrarReporte(periodo) {
    periodoActual = periodo;
    // Actualizar botones
    document.querySelectorAll('.reporte-btn').forEach(b => {
        b.classList.remove('border-[#6b4f3a]', 'bg-[#6b4f3a]', 'text-white');
        b.classList.add('border-gray-200', 'text-gray-600');
    });
    const btn = document.getElementById('rbtn-' + periodo);
    if (btn) {
        btn.classList.add('border-[#6b4f3a]', 'bg-[#6b4f3a]', 'text-white');
        btn.classList.remove('border-gray-200', 'text-gray-600');
    }
    renderReporte(periodo);
}

function renderReporte(periodo) {
    const d = reporteData[periodo];
    if (!d) return;

    // KPIs
    const ticket   = d.pedidos > 0 ? (d.ingresos / d.pedidos).toFixed(2) : 0;
    const tasaEntr = d.pedidos > 0 ? Math.round(d.entregados / d.pedidos * 100) : 0;

    document.getElementById('r-ingresos').textContent    = '$' + d.ingresos.toLocaleString('es-CO');
    document.getElementById('r-pedidos').textContent     = d.pedidos;
    document.getElementById('r-ticket').textContent      = '$' + ticket;
    document.getElementById('r-entrega').textContent     = tasaEntr + '%';
    document.getElementById('r-ingresos-var').textContent = '↑ +12% vs período anterior';
    document.getElementById('r-pedidos-var').textContent  = d.entregados + ' entregados';
    document.getElementById('r-grafica-label').textContent = d.label;

    // Gráfica de barras
    const maxVal = Math.max(...d.barras.map(b => b.v));
    const graficaEl = document.getElementById('grafica-ventas');
    const labelsEl  = document.getElementById('grafica-labels');

    graficaEl.innerHTML = d.barras.map(b => {
        const pct = Math.round(b.v / maxVal * 100);
        return `<div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px">
            <span style="font-size:8px;color:#9ca3af">$${b.v >= 1000 ? (b.v/1000).toFixed(1)+'k' : b.v}</span>
            <div style="width:100%;background:linear-gradient(to top,#4b3621,#9b7558);border-radius:4px 4px 0 0;height:${pct}%;min-height:4px;transition:height 0.5s ease"></div>
        </div>`;
    }).join('');

    labelsEl.innerHTML = d.barras.map(b =>
        `<div style="flex:1;text-align:center;font-size:9px;color:#9ca3af">${b.l}</div>`
    ).join('');

    // Categorías
    document.getElementById('grafica-categorias').innerHTML = categoriaVentas.map(c => `
        <div>
            <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-600 font-medium">${c.nombre}</span>
                <span class="text-gray-500">${c.pct}%</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="h-2 rounded-full transition-all duration-700" style="width:${c.pct}%;background:${c.color}"></div>
            </div>
        </div>`).join('');

    // Top productos
    document.getElementById('top-productos').innerHTML = topProductos.map((p, i) => `
        <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-black flex-shrink-0"
                 style="background:${i===0?'#4b3621':i===1?'#6b4f3a':i===2?'#9b7558':'#e8d8c3'};color:${i<3?'white':'#6b4f3a'}">
                ${i+1}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-800 truncate">${p.nombre}</p>
                <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
                    <div class="bg-[#6b4f3a] h-1.5 rounded-full" style="width:${Math.round(p.unidades/topProductos[0].unidades*100)}%"></div>
                </div>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-xs font-bold text-gray-700">${p.unidades} ud</p>
                <p class="text-xs text-green-600">$${p.ingresos.toLocaleString()}</p>
            </div>
        </div>`).join('');

    // Estado de pedidos
    const estados = [
        { label:'Entregados',  count: d.entregados,                          color:'bg-green-100 text-green-700',  icon:'fa-check-circle' },
        { label:'En camino',   count: Math.round(d.pedidos * 0.15),          color:'bg-blue-100 text-blue-700',    icon:'fa-truck' },
        { label:'Procesando',  count: Math.round(d.pedidos * 0.10),          color:'bg-purple-100 text-purple-700',icon:'fa-spinner' },
        { label:'Pendientes',  count: d.pedidos - d.entregados - Math.round(d.pedidos*0.25), color:'bg-amber-100 text-amber-700', icon:'fa-clock' },
    ];
    document.getElementById('estado-pedidos-reporte').innerHTML = estados.map(e => `
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas ${e.icon} text-sm ${e.color.split(' ')[1]}"></i>
                <span class="text-sm text-gray-700">${e.label}</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-24 bg-gray-100 rounded-full h-2">
                    <div class="${e.color.split(' ')[0]} h-2 rounded-full" style="width:${d.pedidos>0?Math.round(e.count/d.pedidos*100):0}%"></div>
                </div>
                <span class="text-sm font-bold text-gray-700 w-6 text-right">${e.count}</span>
            </div>
        </div>`).join('');

    // Tabla detallada
    const pedidosFiltrados = pedidosData.slice(0, d.pedidos);
    document.getElementById('r-tabla-count').textContent = pedidosFiltrados.length + ' registros';
    document.getElementById('tabla-reporte-ventas').innerHTML = pedidosFiltrados.map(p => `
        <tr>
            <td class="font-mono text-xs font-bold text-[#6b4f3a]">${p.id}</td>
            <td class="font-medium">${p.cliente}</td>
            <td class="text-gray-500 text-xs">${p.fecha}</td>
            <td class="text-gray-500 text-xs max-w-[160px] truncate">${p.productos}</td>
            <td class="font-bold text-green-700">${p.total}</td>
            <td><span class="badge-estado ${estadoColors[p.estado]||'bg-gray-100 text-gray-600'}">${p.estado}</span></td>
        </tr>`).join('');
}

function exportarReporte() {
    const d = reporteData[periodoActual];
    const pedidosFiltrados = pedidosData.slice(0, d.pedidos);

    let csv = 'ID,Cliente,Fecha,Productos,Total,Estado\n';
    pedidosFiltrados.forEach(p => {
        csv += `"${p.id}","${p.cliente}","${p.fecha}","${p.productos}","${p.total}","${p.estado}"\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const a    = document.createElement('a');
    a.href     = url;
    a.download = `reporte_ventas_${periodoActual}_${new Date().toISOString().slice(0,10)}.csv`;
    a.click();
    URL.revokeObjectURL(url);
}
