<?php
require_once dirname(__DIR__) . '/config/database.php';

// Solo admins pueden entrar
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$nombreAdmin = $_SESSION['nombre'] ?? 'Administrador';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin — Salinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/salinas.css">
</head>
<body class="bg-[#f5f5f5]">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <div id="admin-sidebar">
        <div class="p-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 w-9 h-9 rounded-lg flex items-center justify-center font-bold text-white serif">S</div>
                <div>
                    <p class="font-bold text-white tracking-widest text-sm">SALINAS</p>
                    <p class="text-white/50 text-xs">Panel Admin</p>
                </div>
            </div>
        </div>
        <nav class="py-4">
            <p class="text-white/30 text-xs uppercase tracking-widest px-5 mb-2 mt-2">Principal</p>
            <div class="admin-nav-item activo" onclick="cambiarPanel('dashboard')"><i class="fas fa-chart-line w-4"></i>Dashboard</div>
            <div class="admin-nav-item" onclick="cambiarPanel('productos')"><i class="fas fa-box w-4"></i>Productos</div>
            <div class="admin-nav-item" onclick="cambiarPanel('pedidos')"><i class="fas fa-shopping-cart w-4"></i>Pedidos</div>
            <div class="admin-nav-item" onclick="cambiarPanel('usuarios')"><i class="fas fa-users w-4"></i>Usuarios</div>
            <div class="admin-nav-item" onclick="cambiarPanel('reportes')"><i class="fas fa-chart-bar w-4"></i>Reportes</div>
            <p class="text-white/30 text-xs uppercase tracking-widest px-5 mb-2 mt-4">Sistema</p>
            <div class="admin-nav-item" onclick="window.location.href='index.php'"><i class="fas fa-store w-4"></i>Ver tienda</div>
            <div class="admin-nav-item" onclick="window.location.href='logout.php'"><i class="fas fa-sign-out-alt w-4"></i>Cerrar sesión</div>
        </nav>
    </div>

    <!-- CONTENIDO -->
    <div class="flex-1 overflow-auto bg-[#f5f5f5]">

        <!-- Header -->
        <div class="bg-white border-b px-6 py-4 flex justify-between items-center sticky top-0 z-10">
            <div>
                <h1 class="font-bold text-lg text-gray-800" id="admin-titulo">Dashboard</h1>
                <p class="text-gray-400 text-xs" id="admin-subtitulo">Resumen general de la tienda</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-gray-400" id="admin-fecha"></span>
                <div class="flex items-center gap-2 bg-[#fdf8f5] px-3 py-1.5 rounded-lg">
                    <div class="w-7 h-7 bg-[#6b4f3a] rounded-full flex items-center justify-center text-white text-xs font-bold">
                        <?= strtoupper(substr($nombreAdmin, 0, 1)) ?>
                    </div>
                    <span class="text-sm font-medium text-gray-700"><?= htmlspecialchars($nombreAdmin) ?></span>
                </div>
            </div>
        </div>

        <!-- DASHBOARD -->
        <div id="panel-dashboard" class="admin-panel activo p-6">
            <!-- Alertas de stock -->
            <div id="alertas-stock" class="hidden mb-5"></div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="stat-card"><div class="flex items-center justify-between mb-2"><p class="text-xs text-gray-500 uppercase tracking-wide">Ventas hoy</p><div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center"><i class="fas fa-dollar-sign text-green-600 text-xs"></i></div></div><p class="text-2xl font-bold text-gray-800">$1,240</p><p class="text-xs text-green-600 mt-1"><i class="fas fa-arrow-up mr-1"></i>+12% vs ayer</p></div>
                <div class="stat-card"><div class="flex items-center justify-between mb-2"><p class="text-xs text-gray-500 uppercase tracking-wide">Pedidos</p><div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-shopping-bag text-blue-600 text-xs"></i></div></div><p class="text-2xl font-bold text-gray-800" id="stat-pedidos">8</p><p class="text-xs text-blue-600 mt-1"><i class="fas fa-arrow-up mr-1"></i>+3 nuevos</p></div>
                <div class="stat-card"><div class="flex items-center justify-between mb-2"><p class="text-xs text-gray-500 uppercase tracking-wide">Usuarios</p><div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center"><i class="fas fa-users text-purple-600 text-xs"></i></div></div><p class="text-2xl font-bold text-gray-800" id="stat-usuarios">4</p><p class="text-xs text-purple-600 mt-1"><i class="fas fa-arrow-up mr-1"></i>+2 esta semana</p></div>
                <div class="stat-card"><div class="flex items-center justify-between mb-2"><p class="text-xs text-gray-500 uppercase tracking-wide">Productos</p><div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center"><i class="fas fa-box text-amber-600 text-xs"></i></div></div><p class="text-2xl font-bold text-gray-800" id="stat-prods">21</p><p class="text-xs text-amber-600 mt-1">En catálogo</p></div>
            </div>
            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div class="bg-white rounded-xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-1 text-sm">Ventas esta semana</h3>
                    <p class="text-gray-400 text-xs mb-4">Ingresos diarios</p>
                    <div class="bar-chart">
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:60%"></div><span style="font-size:9px;color:#9ca3af">Lun</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:80%"></div><span style="font-size:9px;color:#9ca3af">Mar</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:45%"></div><span style="font-size:9px;color:#9ca3af">Mié</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:90%"></div><span style="font-size:9px;color:#9ca3af">Jue</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:70%"></div><span style="font-size:9px;color:#9ca3af">Vie</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:100%"></div><span style="font-size:9px;color:#9ca3af">Sáb</span></div>
                        <div style="display:flex;flex-direction:column;align-items:center;gap:4px;flex:1"><div class="bar" style="height:55%"></div><span style="font-size:9px;color:#9ca3af">Dom</span></div>
                    </div>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-1 text-sm">Más vendidos</h3>
                    <p class="text-gray-400 text-xs mb-4">Esta semana</p>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#fdf8f5] rounded-lg flex items-center justify-center text-xs font-bold text-[#6b4f3a]">1</div><div class="flex-1"><p class="text-sm font-medium">Buzo Oversized Negro</p><div class="w-full bg-gray-100 rounded-full h-1.5 mt-1"><div class="bg-[#6b4f3a] h-1.5 rounded-full" style="width:85%"></div></div></div><span class="text-xs font-bold text-gray-600">34 ud</span></div>
                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#fdf8f5] rounded-lg flex items-center justify-center text-xs font-bold text-[#6b4f3a]">2</div><div class="flex-1"><p class="text-sm font-medium">Blazer Azul Marino</p><div class="w-full bg-gray-100 rounded-full h-1.5 mt-1"><div class="bg-[#6b4f3a] h-1.5 rounded-full" style="width:65%"></div></div></div><span class="text-xs font-bold text-gray-600">26 ud</span></div>
                        <div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#fdf8f5] rounded-lg flex items-center justify-center text-xs font-bold text-[#6b4f3a]">3</div><div class="flex-1"><p class="text-sm font-medium">Jean Slim Azul</p><div class="w-full bg-gray-100 rounded-full h-1.5 mt-1"><div class="bg-[#6b4f3a] h-1.5 rounded-full" style="width:50%"></div></div></div><span class="text-xs font-bold text-gray-600">20 ud</span></div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-sm">Pedidos recientes</h3>
                    <button onclick="cambiarPanel('pedidos')" class="text-xs text-[#6b4f3a] font-medium hover:underline">Ver todos</button>
                </div>
                <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>ID</th><th>Cliente</th><th>Productos</th><th>Total</th><th>Estado</th></tr></thead><tbody id="tabla-pedidos-dash"></tbody></table></div>
            </div>
        </div>

        <!-- PRODUCTOS -->
        <div id="panel-productos" class="admin-panel p-6">
            <div class="flex justify-end mb-5">
                <button onclick="abrirModalProducto()" class="bg-[#6b4f3a] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#4b3621]"><i class="fas fa-plus mr-2"></i>Nuevo producto</button>
            </div>
            <!-- Modal producto -->
            <div id="modal-producto" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
                    <div class="flex justify-between items-center mb-5"><h3 class="font-bold text-lg" id="modal-prod-titulo">Nuevo producto</h3><button onclick="cerrarModalProducto()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button></div>
                    <div class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Nombre</label><input type="text" id="mp-nombre" class="input-field" placeholder="Ej: Buzo Negro"></div>
                            <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Precio ($)</label><input type="number" id="mp-precio" class="input-field" placeholder="99"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Categoría</label>
                                <select id="mp-categoria" class="input-field"><option value="buzos">Buzos</option><option value="camisas">Camisas</option><option value="chaquetas">Chaquetas</option><option value="pantalones">Pantalones</option><option value="accesorios">Accesorios</option><option value="nuevos">Nuevos</option><option value="promociones">Promociones</option></select>
                            </div>
                            <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Stock</label><input type="number" id="mp-stock" class="input-field" placeholder="10"></div>
                        </div>
                        <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">URL de imagen</label><input type="text" id="mp-img" class="input-field" placeholder="https://..."></div>
                        <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Descripción</label><textarea id="mp-desc" class="input-field" rows="2" placeholder="Descripción breve..."></textarea></div>
                    </div>
                    <div class="flex gap-3 mt-5">
                        <button onclick="cerrarModalProducto()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-gray-500 text-sm font-medium">Cancelar</button>
                        <button onclick="guardarProducto()" class="flex-1 btn-primary" style="width:auto">Guardar</button>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b flex gap-3 items-center">
                    <div class="relative flex-1 max-w-xs"><i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="text" id="buscar-producto" oninput="filtrarTablaProductos()" class="input-field pl-9 py-2" placeholder="Buscar..."></div>
                    <span class="text-xs text-gray-400" id="conteo-prods"></span>
                </div>
                <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead><tbody id="tabla-productos"></tbody></table></div>
            </div>
        </div>

        <!-- PEDIDOS -->
        <div id="panel-pedidos" class="admin-panel p-6">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b"><h3 class="font-bold text-gray-800 text-sm">Todos los pedidos</h3></div>
                <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Productos</th><th>Total</th><th>Estado</th><th>Cambiar estado</th></tr></thead><tbody id="tabla-pedidos-full"></tbody></table></div>
            </div>
        </div>

        <!-- USUARIOS -->
        <div id="panel-usuarios" class="admin-panel p-6">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b"><h3 class="font-bold text-gray-800 text-sm">Usuarios registrados</h3></div>
                <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>Usuario</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Registro</th><th>Rol</th></tr></thead><tbody id="tabla-usuarios"></tbody></table></div>
            </div>
        </div>

        <!-- REPORTES -->
        <div id="panel-reportes" class="admin-panel p-6">

            <!-- Filtro de período -->
            <div class="flex flex-wrap items-center gap-3 mb-6">
                <span class="text-sm font-semibold text-gray-700">Período:</span>
                <div class="flex gap-2">
                    <button onclick="filtrarReporte('semana')"  id="rbtn-semana"  class="reporte-btn activo-r px-4 py-1.5 rounded-xl text-xs font-semibold border-2 border-[#6b4f3a] bg-[#6b4f3a] text-white">Esta semana</button>
                    <button onclick="filtrarReporte('mes')"     id="rbtn-mes"     class="reporte-btn px-4 py-1.5 rounded-xl text-xs font-semibold border-2 border-gray-200 text-gray-600 hover:border-[#6b4f3a]">Este mes</button>
                    <button onclick="filtrarReporte('trimestre')" id="rbtn-trimestre" class="reporte-btn px-4 py-1.5 rounded-xl text-xs font-semibold border-2 border-gray-200 text-gray-600 hover:border-[#6b4f3a]">Trimestre</button>
                    <button onclick="filtrarReporte('anio')"    id="rbtn-anio"    class="reporte-btn px-4 py-1.5 rounded-xl text-xs font-semibold border-2 border-gray-200 text-gray-600 hover:border-[#6b4f3a]">Este año</button>
                </div>
                <button onclick="exportarReporte()" class="ml-auto flex items-center gap-2 bg-green-600 text-white px-4 py-1.5 rounded-xl text-xs font-semibold hover:bg-green-700 transition-colors">
                    <i class="fas fa-file-csv"></i> Exportar CSV
                </button>
            </div>

            <!-- KPIs -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="stat-card border-l-4 border-green-500">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Ingresos totales</p>
                    <p class="text-2xl font-black text-gray-800" id="r-ingresos">$0</p>
                    <p class="text-xs text-green-600 mt-1" id="r-ingresos-var"></p>
                </div>
                <div class="stat-card border-l-4 border-blue-500">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Pedidos</p>
                    <p class="text-2xl font-black text-gray-800" id="r-pedidos">0</p>
                    <p class="text-xs text-blue-600 mt-1" id="r-pedidos-var"></p>
                </div>
                <div class="stat-card border-l-4 border-purple-500">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Ticket promedio</p>
                    <p class="text-2xl font-black text-gray-800" id="r-ticket">$0</p>
                    <p class="text-xs text-purple-600 mt-1">Por pedido</p>
                </div>
                <div class="stat-card border-l-4 border-amber-500">
                    <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Tasa entrega</p>
                    <p class="text-2xl font-black text-gray-800" id="r-entrega">0%</p>
                    <p class="text-xs text-amber-600 mt-1">Pedidos entregados</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5 mb-5">

                <!-- Gráfica de ventas por período -->
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h3 class="font-bold text-gray-800 text-sm mb-1">Ventas por período</h3>
                    <p class="text-gray-400 text-xs mb-4" id="r-grafica-label">Ingresos diarios</p>
                    <div id="grafica-ventas" class="flex items-end gap-1.5" style="height:130px"></div>
                    <div id="grafica-labels" class="flex gap-1.5 mt-1"></div>
                </div>

                <!-- Ventas por categoría -->
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h3 class="font-bold text-gray-800 text-sm mb-1">Ventas por categoría</h3>
                    <p class="text-gray-400 text-xs mb-4">Distribución de ingresos</p>
                    <div id="grafica-categorias" class="space-y-2.5"></div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-5 mb-5">

                <!-- Top productos -->
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h3 class="font-bold text-gray-800 text-sm mb-4">Top 5 productos más vendidos</h3>
                    <div id="top-productos" class="space-y-3"></div>
                </div>

                <!-- Estado de pedidos -->
                <div class="bg-white rounded-xl shadow-sm p-5">
                    <h3 class="font-bold text-gray-800 text-sm mb-4">Estado de pedidos</h3>
                    <div id="estado-pedidos-reporte" class="space-y-3"></div>
                </div>
            </div>

            <!-- Tabla detallada -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-sm">Detalle de ventas</h3>
                    <span class="text-xs text-gray-400" id="r-tabla-count"></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="tabla-admin">
                        <thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Productos</th><th>Total</th><th>Estado</th></tr></thead>
                        <tbody id="tabla-reporte-ventas"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="js/datos.js"></script>
<script src="js/admin.js"></script>
<script>
    document.getElementById('admin-fecha').textContent = new Date().toLocaleDateString('es-CO', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
    document.getElementById('stat-prods').textContent    = catalogoProductos.length;
    document.getElementById('stat-pedidos').textContent  = pedidosData.length;
    document.getElementById('stat-usuarios').textContent = usuariosRegistrados.length;
    renderTablaProductos();
    renderTablaPedidosDash();
    renderTablaPedidosFull();
    renderTablaUsuarios();
    mostrarAlertasStock();
</script>

<!-- BOTÓN WHATSAPP -->
<div class="fixed bottom-6 right-6 z-[90] flex flex-col items-end gap-2">
    <div id="wa-bubble-admin" class="hidden bg-white rounded-2xl shadow-xl p-4 max-w-[220px] text-sm border border-gray-100">
        <div class="flex items-center gap-2 mb-2">
            <div class="w-8 h-8 rounded-full bg-[#25D366] flex items-center justify-center flex-shrink-0">
                <i class="fab fa-whatsapp text-white text-sm"></i>
            </div>
            <div>
                <p class="font-bold text-gray-800 text-xs">Soporte Salinas</p>
                <p class="text-green-500 text-xs">● En línea</p>
            </div>
        </div>
        <p class="text-gray-600 text-xs leading-relaxed">¿Necesitas ayuda con el panel?</p>
        <a href="https://wa.me/573213518317?text=Hola%2C%20necesito%20soporte%20con%20el%20panel%20admin%20de%20Salinas"
           target="_blank"
           class="mt-3 block w-full text-center bg-[#25D366] text-white text-xs font-semibold py-2 rounded-xl hover:bg-[#1ebe5d] transition-colors">
            Iniciar chat <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <button onclick="document.getElementById('wa-bubble-admin').classList.toggle('hidden')"
            class="w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-transform"
            style="background:#25D366">
        <i class="fab fa-whatsapp text-white text-3xl"></i>
    </button>
</div>
</body>
</html>
