<?php
require_once __DIR__ . '/../config/config.php';

// Si es admin, mandarlo a su panel
if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
    header('Location: admin.php');
    exit;
}

// Datos de sesión para inyectar en JS
$phpSesion = null;
if (isset($_SESSION['rol'])) {
    $phpSesion = [
        'nombre' => $_SESSION['nombre'] ?? 'Usuario',
        'rol'    => $_SESSION['rol'],
        'id'     => $_SESSION['usuario_id'] ?? 0,
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salinas — Tienda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/salinas.css">
    <?php if ($phpSesion): ?>
    <script>
        // Inyectar sesión PHP en sessionStorage para que el JS la detecte
        sessionStorage.setItem('salinas_usuario', JSON.stringify({
            nombre: <?= json_encode($phpSesion['nombre']) ?>,
            rol:    <?= json_encode($phpSesion['rol']) ?>,
            id:     <?= intval($phpSesion['id']) ?>
        }));
    </script>
    <?php endif; ?>
</head>
<body class="bg-[#f5f5f5]">

<!-- ============================================================ -->
<!--                      VISTA: LOGIN                           -->
<!-- ============================================================ -->
<div id="vista-login" class="vista">
    <div class="login-card">
        <div class="login-header">
            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                <span class="text-white font-bold text-2xl serif">S</span>
            </div>
            <h1 class="serif text-2xl font-bold">SALINAS</h1>
            <p class="text-white/60 text-sm tracking-widest">ORIGINAL</p>
        </div>
        <div class="p-7">
            <h2 class="font-bold text-lg text-gray-800 mb-1">Bienvenido</h2>
            <p class="text-gray-400 text-sm mb-5">Selecciona cómo quieres ingresar</p>

            <!-- Selector de rol -->
            <div class="flex gap-3 mb-5">
                <div class="rol-btn selected" id="rol-cliente" onclick="seleccionarRol('cliente')">
                    <i class="fas fa-user text-[#6b4f3a] text-xl mb-1 block"></i>
                    <p class="font-semibold text-sm text-gray-800">Cliente</p>
                    <p class="text-xs text-gray-400 mt-0.5">Comprar productos</p>
                </div>
                <div class="rol-btn" id="rol-admin" onclick="seleccionarRol('admin')">
                    <i class="fas fa-shield-alt text-[#6b4f3a] text-xl mb-1 block"></i>
                    <p class="font-semibold text-sm text-gray-800">Administrador</p>
                    <p class="text-xs text-gray-400 mt-0.5">Gestionar tienda</p>
                </div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Correo electrónico</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="email" id="l-email" class="input-field pl-9" placeholder="tu@correo.com">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Contraseña</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="password" id="l-pass" class="input-field pl-9 pr-9" placeholder="••••••••">
                        <button type="button" onclick="togglePass('l-pass',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500"><i class="fas fa-eye text-sm"></i></button>
                    </div>
                </div>
                <p id="l-error" class="text-red-500 text-xs hidden text-center"></p>
                <button class="btn-primary" onclick="hacerLogin()">
                    <i class="fas fa-sign-in-alt mr-2"></i>Ingresar
                </button>
            </div>


            <div id="hint-cliente" class="mt-4 p-3 bg-[#fdf8f5] border border-[#e8d8c3] rounded-xl text-xs text-[#6b4f3a]">
                <i class="fas fa-info-circle mr-1"></i>
                Ingresa con cualquier correo válido y contraseña
            </div>

            <p class="text-center text-xs text-gray-400 mt-5">
                ¿Primera vez? <button onclick="irTiendaYRegistrar()" class="text-[#6b4f3a] font-semibold">Crea tu cuenta</button>
            </p>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!--                    VISTA: TIENDA (CLIENTE)                  -->
<!-- ============================================================ -->
<div id="vista-tienda" class="vista activa">

    <!-- OVERLAY CARRITO -->
    <div id="overlay" onclick="cerrarCarrito()" class="fixed inset-0 bg-black/40 z-40 hidden opacity-0"></div>

    <!-- PANEL CARRITO -->
    <div id="carrito-panel" class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl z-50 flex flex-col">
        <div class="flex items-center justify-between px-5 py-4 border-b">
            <div class="flex items-center gap-2"><i class="fas fa-shopping-bag text-[#6b4f3a]"></i><h2 class="font-bold text-lg">Mi Carrito</h2></div>
            <button onclick="cerrarCarrito()" class="text-gray-400 hover:text-gray-700 text-xl"><i class="fas fa-times"></i></button>
        </div>
        <div id="carrito-items" class="flex-1 overflow-y-auto px-5 py-4 space-y-4 hidden"></div>
        <div id="carrito-vacio" class="flex-1 flex flex-col items-center justify-center text-gray-400 gap-3">
            <i class="fas fa-shopping-bag text-5xl text-gray-200"></i>
            <p class="text-sm">Tu carrito está vacío</p>
            <button onclick="cerrarCarrito()" class="text-[#6b4f3a] text-sm font-semibold hover:underline">Seguir comprando</button>
        </div>
        <div id="carrito-footer" class="border-t px-5 py-4 hidden">
            <div class="flex justify-between text-sm mb-1"><span class="text-gray-500">Subtotal</span><span id="subtotal" class="font-semibold">$0.00</span></div>
            <div class="flex justify-between text-sm mb-4"><span class="text-gray-500">Envío</span><span class="text-green-600 font-medium">Gratis</span></div>
            <div class="flex justify-between font-bold text-base mb-4"><span>Total</span><span id="total" class="text-[#6b4f3a]">$0.00</span></div>
            <button onclick="abrirPago()" class="w-full bg-[#6b4f3a] text-white py-3 rounded-xl font-semibold hover:bg-[#4b3621] transition-colors"><i class="fas fa-lock mr-2"></i>Finalizar compra</button>
            <button onclick="cerrarCarrito()" class="w-full mt-2 text-sm text-gray-500 hover:text-gray-700 py-1">Seguir comprando</button>
        </div>
    </div>

    <!-- MODAL REGISTRO -->
    <div id="modal-registro" class="fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div id="modal-box" class="w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden flex max-h-[90vh]">
            <div class="panel-izq hidden md:flex flex-col justify-between p-8 w-2/5 text-white relative z-10 flex-shrink-0">
                <div class="flex items-center gap-3"><div class="bg-white/20 w-9 h-9 rounded-lg flex items-center justify-center font-bold">S</div><div><p class="font-bold tracking-widest text-sm">SALINAS</p><p class="text-white/60 text-xs">ORIGINAL</p></div></div>
                <div><h2 class="serif text-2xl font-bold leading-snug mb-3">Estilo que<br>te define.</h2><p class="text-white/70 text-xs leading-relaxed">Únete a miles de clientes que disfrutan envíos gratis y colecciones exclusivas.</p></div>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-xs text-white/80"><div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center"><i class="fas fa-truck text-xs"></i></div>Envío gratis en compras +$1,000</div>
                    <div class="flex items-center gap-3 text-xs text-white/80"><div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center"><i class="fas fa-undo text-xs"></i></div>Devoluciones hasta 30 días</div>
                    <div class="flex items-center gap-3 text-xs text-white/80"><div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center"><i class="fas fa-lock text-xs"></i></div>Compra 100% segura</div>
                </div>
            </div>
            <div class="flex-1 flex flex-col overflow-y-auto">
                <div class="px-7 py-6 flex-1">
                    <div class="flex justify-end mb-2"><button onclick="cerrarRegistro()" class="text-gray-300 hover:text-gray-500 text-xl"><i class="fas fa-times"></i></button></div>
                    <div class="flex bg-gray-100 rounded-xl p-1 mb-5">
                        <button class="tab-btn active" id="tab-login" onclick="mostrarTab('login')">Iniciar sesión</button>
                        <button class="tab-btn" id="tab-registro" onclick="mostrarTab('registro')">Crear cuenta</button>
                    </div>
                    <div id="form-login" class="fade-in">
                        <h1 class="serif text-xl font-bold mb-1">Bienvenido de nuevo</h1>
                        <p class="text-gray-400 text-xs mb-5">Ingresa tus datos para continuar</p>
                        <div class="space-y-3">
                            <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Correo</label><div class="relative"><i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="email" id="login-email" class="input-field pl-9" placeholder="tu@correo.com"></div></div>
                            <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Contraseña</label><div class="relative"><i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="password" id="login-pass" class="input-field pl-9 pr-9" placeholder="••••••••"><button type="button" onclick="togglePass('login-pass',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-eye text-sm"></i></button></div></div>
                            <div class="flex justify-between"><label class="flex items-center gap-2 text-xs text-gray-500 cursor-pointer"><input type="checkbox" class="accent-[#6b4f3a]"> Recordarme</label><a href="#" class="text-xs text-[#6b4f3a] font-medium">¿Olvidaste tu contraseña?</a></div>
                            <button class="btn-primary" onclick="iniciarSesion()">Iniciar sesión</button>
                            <p id="login-error" class="text-red-500 text-xs text-center hidden"></p>
                        </div>
                        <div class="mt-5 pt-4 border-t text-center"><p class="text-xs text-gray-400">¿No tienes cuenta? <button onclick="mostrarTab('registro')" class="text-[#6b4f3a] font-semibold ml-1">Regístrate gratis</button></p></div>
                    </div>
                    <div id="form-registro" class="hidden">
                        <div class="flex items-center gap-2 mb-5 paso-indicador">
                            <span id="dot-1" style="background:#6b4f3a;color:white">1</span>
                            <div id="line-1" class="flex-1 h-0.5 bg-gray-200 transition-all duration-300"></div>
                            <span id="dot-2" style="background:#e5e7eb;color:#9ca3af">2</span>
                            <div id="line-2" class="flex-1 h-0.5 bg-gray-200 transition-all duration-300"></div>
                            <span id="dot-3" style="background:#e5e7eb;color:#9ca3af">3</span>
                        </div>
                        <div id="paso-1" class="fade-in">
                            <h1 class="serif text-xl font-bold mb-1">Crea tu cuenta</h1><p class="text-gray-400 text-xs mb-4">Paso 1 de 3 — Datos personales</p>
                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Nombre</label><input type="text" id="r-nombre" class="input-field" placeholder="Carlos"></div><div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Apellido</label><input type="text" id="r-apellido" class="input-field" placeholder="García"></div></div>
                                <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Correo</label><div class="relative"><i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="email" id="r-email" class="input-field pl-9" placeholder="tu@correo.com"></div></div>
                                <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Teléfono</label><div class="relative"><i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="tel" id="r-telefono" class="input-field pl-9" placeholder="+57 300 123 4567"></div></div>
                                <p id="error-paso1" class="text-red-500 text-xs hidden"></p>
                                <button class="btn-primary" onclick="siguientePaso(1)">Continuar <i class="fas fa-arrow-right ml-1"></i></button>
                            </div>
                        </div>
                        <div id="paso-2" class="hidden fade-in">
                            <h1 class="serif text-xl font-bold mb-1">Contraseña</h1><p class="text-gray-400 text-xs mb-4">Paso 2 de 3 — Seguridad</p>
                            <div class="space-y-3">
                                <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Contraseña</label><div class="relative"><i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="password" id="r-pass" class="input-field pl-9 pr-9" placeholder="Mínimo 8 caracteres" oninput="checkStrength(this.value)"><button type="button" onclick="togglePass('r-pass',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-eye text-sm"></i></button></div><div class="flex gap-1 mt-1.5"><div id="sb1" class="flex-1 h-1 rounded bg-gray-200"></div><div id="sb2" class="flex-1 h-1 rounded bg-gray-200"></div><div id="sb3" class="flex-1 h-1 rounded bg-gray-200"></div><div id="sb4" class="flex-1 h-1 rounded bg-gray-200"></div></div><p id="strength-label" class="text-xs text-gray-400 mt-0.5"></p></div>
                                <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Confirmar</label><div class="relative"><i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="password" id="r-pass2" class="input-field pl-9 pr-9" placeholder="Repite tu contraseña"><button type="button" onclick="togglePass('r-pass2',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-eye text-sm"></i></button></div></div>
                                <p id="error-paso2" class="text-red-500 text-xs hidden"></p>
                                <div class="flex gap-3"><button class="flex-1 py-2.5 border border-gray-200 rounded-xl text-gray-500 text-sm" onclick="irPaso(1)"><i class="fas fa-arrow-left mr-1"></i>Atrás</button><button class="flex-1 btn-primary" style="width:auto" onclick="siguientePaso(2)">Continuar <i class="fas fa-arrow-right ml-1"></i></button></div>
                            </div>
                        </div>
                        <div id="paso-3" class="hidden fade-in">
                            <h1 class="serif text-xl font-bold mb-1">Dirección</h1><p class="text-gray-400 text-xs mb-4">Paso 3 de 3 — Envío</p>
                            <div class="space-y-3">
                                <div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Dirección</label><div class="relative"><i class="fas fa-map-marker-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i><input type="text" id="r-direccion" class="input-field pl-9" placeholder="Calle y número"></div></div>
                                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">Ciudad</label><input type="text" id="r-ciudad" class="input-field" placeholder="Bogotá"></div><div><label class="block text-xs font-semibold text-gray-600 mb-1 uppercase tracking-wide">C.P.</label><input type="text" id="r-cp" class="input-field" placeholder="110111"></div></div>
                                <label class="flex items-start gap-2 text-xs text-gray-500 cursor-pointer"><input type="checkbox" id="r-terminos" class="mt-0.5 accent-[#6b4f3a]"><span>Acepto los <a href="#" class="text-[#6b4f3a]">términos y condiciones</a> y la <a href="#" class="text-[#6b4f3a]">política de privacidad</a></span></label>
                                <p id="error-paso3" class="text-red-500 text-xs hidden"></p>
                                <div class="flex gap-3"><button class="flex-1 py-2.5 border border-gray-200 rounded-xl text-gray-500 text-sm" onclick="irPaso(2)"><i class="fas fa-arrow-left mr-1"></i>Atrás</button><button class="flex-1 btn-primary" style="width:auto" onclick="finalizarRegistro()">Crear cuenta</button></div>
                            </div>
                        </div>
                        <div id="paso-exito" class="hidden fade-in text-center py-4">
                            <div class="check-circle"><i class="fas fa-check text-green-600 text-2xl"></i></div>
                            <h2 class="serif text-xl font-bold mb-1">¡Cuenta creada!</h2>
                            <p class="text-gray-400 text-sm mb-1">Bienvenido, <strong id="nombre-bienvenida"></strong>. 🎉</p>
                            <p class="text-gray-400 text-xs mb-5">Tu pedido está siendo procesado.</p>
                            <button class="btn-primary" onclick="cerrarRegistro()"><i class="fas fa-store mr-2"></i>Volver a la tienda</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <div class="bg-white shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-[#4b3621] text-white w-10 h-10 flex items-center justify-center rounded-lg font-bold text-lg">S</div>
                <div><p class="font-bold tracking-widest">SALINAS</p><p class="text-xs text-gray-500">ORIGINAL</p></div>
            </div>
            <div class="hidden md:flex gap-6 text-gray-600" id="nav-links">
                <a id="nav-inicio" onclick="navegar('inicio')" class="nav-link font-semibold text-black border-b-2 border-[#6b4f3a] pb-1 cursor-pointer">Inicio</a>
                <a id="nav-catalogo" onclick="navegar('catalogo')" class="nav-link cursor-pointer hover:text-black">Catálogo</a>
                <a id="nav-pedidos" onclick="navegar('pedidos')" class="nav-link cursor-pointer hover:text-black">Mis pedidos</a>
                <a id="nav-favoritos" onclick="navegar('favoritos')" class="nav-link cursor-pointer hover:text-black">Favoritos</a>
                <a id="nav-ofertas" onclick="navegar('ofertas')" class="nav-link cursor-pointer hover:text-black">Ofertas</a>
                <a href="devoluciones.php" class="nav-link cursor-pointer hover:text-black">Devoluciones</a>
            </div>
            <div class="flex items-center gap-3">
                <!-- Botón admin — solo visible si inició como admin -->
                <button id="btn-ir-admin" onclick="mostrarVista('vista-admin')" class="hidden bg-[#3b2512] text-white text-xs px-3 py-1.5 rounded-lg font-medium hover:bg-black transition-colors">
                    <i class="fas fa-shield-alt mr-1"></i>Admin
                </button>
                <button onclick="abrirCarrito()" class="relative cursor-pointer">
                    <i class="fas fa-shopping-bag text-gray-600 text-xl hover:text-[#6b4f3a] transition-colors"></i>
                    <span id="carrito-contador" class="absolute -top-2 -right-2 bg-[#6b4f3a] text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold hidden">0</span>
                </button>
                <!-- Botones para invitados -->
                <div id="navbar-invitado" class="flex items-center gap-2">
                    <button onclick="window.location.href='login.php'" class="border border-[#6b4f3a] text-[#6b4f3a] text-sm px-4 py-1.5 rounded-lg font-semibold hover:bg-[#fdf8f5] transition-colors">
                        <i class="fas fa-sign-in-alt mr-1"></i>Ingresar
                    </button>
                    <button onclick="window.location.href='registro.php'" class="bg-[#4b3621] text-white text-sm px-4 py-1.5 rounded-lg font-semibold hover:bg-[#3b2512] transition-colors">
                        <i class="fas fa-user-plus mr-1"></i>Registrarse
                    </button>
                </div>
                <!-- Bloque usuario logueado (oculto por defecto) -->
                <div id="navbar-usuario" class="hidden items-center gap-2 flex">
                    <div class="w-8 h-8 bg-[#e8d8c3] rounded-full flex items-center justify-center text-[#6b4f3a] font-bold text-sm" id="avatar-letra">C</div>
                    <div class="text-sm"><p class="font-semibold" id="navbar-saludo">Hola</p><p class="text-gray-500 text-xs" id="navbar-rol">Cliente</p></div>
                    <button onclick="abrirHistorial()" title="Mis compras" class="text-gray-400 hover:text-[#6b4f3a] text-sm ml-1 relative">
                        <i class="fas fa-box"></i>
                    </button>
                    <button onclick="cerrarSesion()" title="Cerrar sesión" class="text-gray-400 hover:text-red-500 text-sm ml-1"><i class="fas fa-sign-out-alt"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- HERO -->
    <div class="max-w-7xl mx-auto px-4 py-8 seccion-hero">
        <div class="grid md:grid-cols-2 gap-6 items-center">
            <div>
                <h1 class="text-4xl font-bold mb-3 serif" id="hero-saludo">Bienvenido, Carlos</h1>
                <p class="text-gray-600 mb-6">Descubre nuestra colección con <span class="font-semibold">estilo, calidad y autenticidad.</span></p>
                <div class="flex items-center bg-white border rounded-full px-4 py-3 shadow-sm">
                    <i class="fas fa-search text-gray-400"></i>
                    <input id="buscador-principal" class="w-full px-3 outline-none text-sm" placeholder="Buscar productos, categorías..." oninput="buscarProductos(this.value)" autocomplete="off">
                    <i class="fas fa-microphone text-gray-400"></i>
                </div>
            </div>
            <div class="bg-[#e8d8c3] rounded-2xl p-8 flex justify-between items-center overflow-hidden">
                <div>
                    <p class="text-sm text-gray-500 uppercase tracking-widest">Nueva Colección</p>
                    <h2 class="text-3xl font-bold mb-4 serif">ESTILO QUE<br>TE DEFINE</h2>
                    <button onclick="navegar('catalogo')" class="bg-[#6b4f3a] text-white px-5 py-2 rounded-lg font-medium">VER COLECCIÓN</button>
                </div>
                <img src="https://images.unsplash.com/photo-1520975916090-3105956dac38?w=300&q=80" onerror="this.style.display='none'" class="w-36 h-44 object-cover rounded-xl shadow-lg">
            </div>
        </div>
    </div>

    <!-- CATEGORÍAS -->
    <div class="max-w-7xl mx-auto px-4 flex gap-3 overflow-x-auto pb-4 seccion-categorias">
        <div onclick="filtrar('todos')" id="btn-todos" class="categoria-btn cursor-pointer bg-[#6b4f3a] text-white px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Todos</div>
        <div onclick="filtrar('nuevos')" id="btn-nuevos" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Nuevos</div>
        <div onclick="filtrar('promociones')" id="btn-promociones" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Promociones</div>
        <div onclick="filtrar('buzos')" id="btn-buzos" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Buzos</div>
        <div onclick="filtrar('camisas')" id="btn-camisas" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Camisas</div>
        <div onclick="filtrar('chaquetas')" id="btn-chaquetas" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Chaquetas</div>
        <div onclick="filtrar('pantalones')" id="btn-pantalones" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Pantalones</div>
        <div onclick="filtrar('accesorios')" id="btn-accesorios" class="categoria-btn cursor-pointer bg-white text-gray-800 px-5 py-3 rounded-xl shadow-sm font-medium whitespace-nowrap">Accesorios</div>
    </div>

    <!-- PRODUCTOS -->
    <div class="max-w-7xl mx-auto px-4 py-8 seccion-productos">
        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-bold">Productos Destacados</h2>
            <p onclick="navegar('catalogo')" class="text-gray-500 text-sm cursor-pointer hover:text-[#6b4f3a]">Ver todo ></p>
        </div>
        <div id="grid-productos" class="grid grid-cols-2 md:grid-cols-4 gap-6"></div>
        <p id="sin-resultados" class="hidden text-center text-gray-400 mt-10 text-sm">No hay productos en esta categoría.</p>
    </div>

    <!-- BENEFICIOS -->
    <div class="bg-[#e9e1d8] py-6 mt-4 seccion-beneficios">
        <div class="max-w-7xl mx-auto grid md:grid-cols-3 text-center gap-4">
            <div><p class="font-semibold">Envío Gratis</p><p class="text-sm text-gray-600">En compras superiores a $1,000</p></div>
            <div>
                <a href="devoluciones.php" class="hover:text-[#6b4f3a] transition-colors">
                    <p class="font-semibold">Cambios y devoluciones</p>
                    <p class="text-sm text-gray-600">Hasta 30 días — <span class="text-[#6b4f3a] font-medium">Ver política</span></p>
                </a>
            </div>
            <div><p class="font-semibold">Compra segura</p><p class="text-sm text-gray-600">Tus datos protegidos</p></div>
        </div>
    </div>

    <!-- ===== MODAL DETALLE PRODUCTO ===== -->
    <div id="modal-detalle" class="fixed inset-0 bg-black/60 z-[70] flex items-center justify-center p-4 opacity-0 pointer-events-none transition-opacity duration-300">
        <div id="detalle-box" class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto transform scale-95 transition-transform duration-300">

            <!-- Botón cerrar -->
            <div class="flex justify-end p-4 pb-0">
                <button onclick="cerrarDetalle()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="grid md:grid-cols-2 gap-6 p-6 pt-2">
                <!-- Imagen -->
                <div class="relative">
                    <div id="detalle-badge" class="absolute top-3 left-3 z-10"></div>
                    <img id="detalle-img" src="" alt="" class="w-full h-72 md:h-80 object-cover rounded-xl bg-gray-100"
                        onerror="this.style.display='none';document.getElementById('detalle-img-placeholder').style.display='flex'">
                    <div id="detalle-img-placeholder" class="hidden w-full h-72 md:h-80 rounded-xl items-center justify-center bg-[#f3f4f6]">
                        <i id="detalle-icon" class="fas fa-tshirt text-6xl" style="color:#6b4f3a;opacity:0.3;"></i>
                    </div>
                </div>

                <!-- Info -->
                <div class="flex flex-col justify-between">
                    <div>
                        <span id="detalle-cat" class="text-xs font-semibold text-[#6b4f3a] uppercase tracking-widest bg-[#fdf8f5] px-3 py-1 rounded-full"></span>
                        <h2 id="detalle-nombre" class="serif text-2xl font-bold text-gray-900 mt-3 mb-1"></h2>
                        <!-- Rating -->
                        <div id="detalle-rating-wrap" class="flex items-center gap-1 mb-3"></div>
                        <div id="detalle-precio-wrap" class="mb-4"></div>
                        <p id="detalle-desc" class="text-gray-500 text-sm leading-relaxed mb-4"></p>

                        <!-- Tallas -->
                        <div class="mb-5">
                            <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Talla</p>
                            <div class="flex gap-2 flex-wrap" id="detalle-tallas">
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">XS</button>
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">S</button>
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">M</button>
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">L</button>
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">XL</button>
                                <button onclick="seleccionarTalla(this)" class="talla-btn w-10 h-10 rounded-lg border-2 border-gray-200 text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">XXL</button>
                            </div>
                            <p id="talla-error" class="text-red-500 text-xs mt-1 hidden">Selecciona una talla</p>
                        </div>

                        <!-- Cantidad -->
                        <div class="mb-5">
                            <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide mb-2">Cantidad</p>
                            <div class="flex items-center gap-3">
                                <button onclick="cambiarCantidadDetalle(-1)" class="w-9 h-9 rounded-lg border-2 border-gray-200 flex items-center justify-center text-gray-600 hover:border-[#6b4f3a] font-bold text-lg transition-colors">−</button>
                                <span id="detalle-cantidad" class="text-lg font-bold text-gray-800 w-6 text-center">1</span>
                                <button onclick="cambiarCantidadDetalle(1)" class="w-9 h-9 rounded-lg border-2 border-gray-200 flex items-center justify-center text-gray-600 hover:border-[#6b4f3a] font-bold text-lg transition-colors">+</button>
                            </div>
                        </div>

                        <!-- Stock -->
                        <div class="flex items-center gap-2 mb-5">
                            <div id="detalle-stock-dot" class="w-2 h-2 rounded-full bg-green-500"></div>
                            <span id="detalle-stock-txt" class="text-xs text-gray-500"></span>
                        </div>
                    </div>

                    <!-- Botones acción -->
                    <div class="flex gap-3">
                        <button onclick="agregarDesdeDetalle()" class="flex-1 bg-[#4b3621] text-white py-3 rounded-xl font-semibold hover:bg-[#3b2512] transition-colors text-sm">
                            <i class="fas fa-shopping-bag mr-2"></i>Agregar al carrito
                        </button>
                        <button id="btn-fav-detalle" onclick="toggleFavoritoDetalle()" class="w-12 h-12 rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-400 hover:border-red-400 hover:text-red-400 transition-colors">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info extra -->
            <div class="border-t mx-6 pt-4 pb-2 grid grid-cols-3 gap-4 text-center">
                <div class="text-xs text-gray-500"><i class="fas fa-truck text-[#6b4f3a] block text-lg mb-1"></i>Envío gratis<br>+$1,000</div>
                <div class="text-xs text-gray-500"><i class="fas fa-undo text-[#6b4f3a] block text-lg mb-1"></i>Devolución<br>30 días</div>
                <div class="text-xs text-gray-500"><i class="fas fa-shield-alt text-[#6b4f3a] block text-lg mb-1"></i>Compra<br>segura</div>
            </div>

            <!-- Sección de reseñas -->
            <div class="px-6 pb-6" id="resenas-contenedor"></div>

        </div>
    </div>
    <!-- ===== MODAL MIS PEDIDOS ===== -->
    <div id="modal-pedidos" class="fixed inset-0 bg-black/60 z-[70] flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h2 class="font-bold text-lg text-gray-800"><i class="fas fa-box text-[#6b4f3a] mr-2"></i>Mis Pedidos</h2>
                <button onclick="cerrarModalPedidos()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500"><i class="fas fa-times"></i></button>
            </div>
            <div id="pedidos-contenido" class="flex-1 overflow-y-auto px-6 py-4"></div>
        </div>
    </div>

    <!-- ===== SECCIÓN CATÁLOGO COMPLETO ===== -->
    <div id="seccion-catalogo" class="hidden max-w-7xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold serif">Catálogo Completo</h2>
                <p class="text-gray-400 text-sm mt-1">Explora toda nuestra colección por categoría</p>
            </div>
            <button onclick="navegar('inicio')" class="text-sm text-[#6b4f3a] font-semibold hover:underline"><i class="fas fa-arrow-left mr-1"></i>Volver al inicio</button>
        </div>
        <!-- Buzos -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-[#e8d8c3] rounded-lg flex items-center justify-center"><i class="fas fa-tshirt text-[#6b4f3a] text-sm"></i></div>
                <h3 class="font-bold text-lg text-gray-800">Buzos</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full cat-count-buzos"></span>
            </div>
            <div id="cat-grid-buzos" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
        <!-- Camisas -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-[#dbeafe] rounded-lg flex items-center justify-center"><i class="fas fa-tshirt text-blue-500 text-sm"></i></div>
                <h3 class="font-bold text-lg text-gray-800">Camisas</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full cat-count-camisas"></span>
            </div>
            <div id="cat-grid-camisas" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
        <!-- Chaquetas -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-[#fce7f3] rounded-lg flex items-center justify-center"><i class="fas fa-vest text-pink-500 text-sm"></i></div>
                <h3 class="font-bold text-lg text-gray-800">Chaquetas</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full cat-count-chaquetas"></span>
            </div>
            <div id="cat-grid-chaquetas" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
        <!-- Pantalones -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-[#d1fae5] rounded-lg flex items-center justify-center"><i class="fas fa-ruler-vertical text-green-600 text-sm"></i></div>
                <h3 class="font-bold text-lg text-gray-800">Pantalones</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full cat-count-pantalones"></span>
            </div>
            <div id="cat-grid-pantalones" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
        <!-- Accesorios -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-[#fef3c7] rounded-lg flex items-center justify-center"><i class="fas fa-watch text-amber-500 text-sm"></i></div>
                <h3 class="font-bold text-lg text-gray-800">Accesorios</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full cat-count-accesorios"></span>
            </div>
            <div id="cat-grid-accesorios" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </div>
    </div>

    <!-- ===== SECCIÓN FAVORITOS ===== -->
    <div id="seccion-favoritos" class="hidden max-w-7xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold serif"><i class="fas fa-heart text-red-400 mr-2"></i>Mis Favoritos</h2>
                <p class="text-gray-400 text-sm mt-1">Productos que guardaste</p>
            </div>
            <button onclick="navegar('inicio')" class="text-sm text-[#6b4f3a] font-semibold hover:underline"><i class="fas fa-arrow-left mr-1"></i>Volver al inicio</button>
        </div>
        <div id="grid-favoritos" class="grid grid-cols-2 md:grid-cols-4 gap-6"></div>
        <div id="favoritos-vacio" class="hidden text-center py-16 text-gray-400">
            <i class="fas fa-heart text-5xl text-gray-200 mb-4 block"></i>
            <p class="font-medium">Aún no tienes favoritos</p>
            <p class="text-sm mt-1">Haz clic en el corazón de cualquier producto para guardarlo aquí</p>
            <button onclick="navegar('catalogo')" class="mt-4 bg-[#6b4f3a] text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-[#4b3621]">Ver catálogo</button>
        </div>
    </div>

</div><!-- fin vista-tienda -->

<!-- ============================================================ -->
<!--                    VISTA: ADMIN                             -->
<!-- ============================================================ -->
<div id="vista-admin" class="vista">
    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <div id="admin-sidebar">
            <div class="p-5 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="bg-white/20 w-9 h-9 rounded-lg flex items-center justify-center font-bold text-white serif">S</div>
                    <div><p class="font-bold text-white tracking-widest text-sm">SALINAS</p><p class="text-white/50 text-xs">Panel Admin</p></div>
                </div>
            </div>
            <nav class="py-4">
                <p class="text-white/30 text-xs uppercase tracking-widest px-5 mb-2 mt-2">Principal</p>
                <div class="admin-nav-item activo" onclick="cambiarPanel('dashboard')"><i class="fas fa-chart-line w-4"></i>Dashboard</div>
                <div class="admin-nav-item" onclick="cambiarPanel('productos')"><i class="fas fa-box w-4"></i>Productos</div>
                <div class="admin-nav-item" onclick="cambiarPanel('pedidos')"><i class="fas fa-shopping-cart w-4"></i>Pedidos</div>
                <div class="admin-nav-item" onclick="cambiarPanel('usuarios')"><i class="fas fa-users w-4"></i>Usuarios</div>
                <p class="text-white/30 text-xs uppercase tracking-widest px-5 mb-2 mt-4">Sistema</p>
                <div class="admin-nav-item" onclick="mostrarVista('vista-tienda')"><i class="fas fa-store w-4"></i>Ver tienda</div>
                <div class="admin-nav-item" onclick="cerrarSesion()"><i class="fas fa-sign-out-alt w-4"></i>Cerrar sesión</div>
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
                        <div class="w-7 h-7 bg-[#6b4f3a] rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
                        <span class="text-sm font-medium text-gray-700">Administrador</span>
                    </div>
                </div>
            </div>

            <!-- DASHBOARD -->
            <div id="panel-dashboard" class="admin-panel activo p-6">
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

            <!-- PRODUCTOS ADMIN -->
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
                            <div><label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">URL de imagen</label><input type="text" id="mp-img" class="input-field" placeholder="https://images.unsplash.com/..."></div>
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

            <!-- PEDIDOS ADMIN -->
            <div id="panel-pedidos" class="admin-panel p-6">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b"><h3 class="font-bold text-gray-800 text-sm">Todos los pedidos</h3></div>
                    <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>ID</th><th>Cliente</th><th>Fecha</th><th>Productos</th><th>Total</th><th>Estado</th><th>Cambiar estado</th></tr></thead><tbody id="tabla-pedidos-full"></tbody></table></div>
                </div>
            </div>

            <!-- USUARIOS ADMIN -->
            <div id="panel-usuarios" class="admin-panel p-6">
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b"><h3 class="font-bold text-gray-800 text-sm">Usuarios registrados</h3></div>
                    <div class="overflow-x-auto"><table class="tabla-admin"><thead><tr><th>Usuario</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Registro</th><th>Rol</th></tr></thead><tbody id="tabla-usuarios"></tbody></table></div>
                </div>
            </div>
        </div>
    </div>
</div><!-- fin vista-admin -->

<!-- ===== MODAL REGISTRO REQUERIDO ===== -->
<div id="modal-registro-requerido" class="fixed inset-0 bg-black/60 z-[85] flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-7 text-center">
        <div class="w-16 h-16 bg-[#fdf8f5] rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-lock text-[#6b4f3a] text-2xl"></i>
        </div>
        <h2 class="font-bold text-xl text-gray-800 mb-2">Inicia sesión para comprar</h2>
        <p class="text-gray-500 text-sm mb-6">Necesitas una cuenta para finalizar tu compra. ¡Es gratis y toma menos de 2 minutos!</p>
        <div class="space-y-3">
            <a href="login.php" class="block w-full bg-[#4b3621] text-white py-3 rounded-xl font-semibold hover:bg-[#3b2512] transition-colors text-sm">
                <i class="fas fa-sign-in-alt mr-2"></i>Iniciar sesión
            </a>
            <a href="registro.php" class="block w-full border-2 border-[#6b4f3a] text-[#6b4f3a] py-3 rounded-xl font-semibold hover:bg-[#fdf8f5] transition-colors text-sm">
                <i class="fas fa-user-plus mr-2"></i>Crear cuenta gratis
            </a>
            <button onclick="document.getElementById('modal-registro-requerido').classList.add('hidden')"
                    class="block w-full text-gray-400 text-sm py-2 hover:text-gray-600">
                Seguir viendo la tienda
            </button>
        </div>
    </div>
</div>

<!-- ===== MODAL HISTORIAL DE COMPRAS ===== -->
<div id="modal-historial" class="fixed inset-0 bg-black/60 z-[80] flex items-end md:items-center justify-center hidden"
     style="transition:opacity 0.3s;opacity:0;pointer-events:none">
    <div class="bg-white w-full md:max-w-lg md:rounded-2xl rounded-t-2xl shadow-2xl flex flex-col max-h-[85vh]"
         style="transform:translateY(30px);transition:transform 0.3s cubic-bezier(.17,.67,.35,1.1)" id="historial-box">

        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#fdf8f5] rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-[#6b4f3a]"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-800">Mis compras</h2>
                    <p class="text-xs text-gray-400" id="historial-count">0 pedidos</p>
                </div>
            </div>
            <button onclick="cerrarHistorial()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Lista -->
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-3" id="historial-lista"></div>

        <!-- Vacío -->
        <div id="historial-vacio" class="hidden flex-1 flex flex-col items-center justify-center py-12 text-gray-400 px-6 text-center">
            <i class="fas fa-box-open text-5xl text-gray-200 mb-4"></i>
            <p class="font-semibold text-gray-600 mb-1">Aún no tienes compras</p>
            <p class="text-sm mb-5">Cuando realices tu primera compra aparecerá aquí con todos los detalles.</p>
            <button onclick="cerrarHistorial()" class="bg-[#4b3621] text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-[#3b2512]">
                <i class="fas fa-store mr-2"></i>Ir a la tienda
            </button>
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t flex-shrink-0 bg-[#fdf8f5]">
            <p class="text-xs text-gray-400 text-center">
                <i class="fas fa-info-circle mr-1"></i>
                Tu historial se guarda en este dispositivo
            </p>
        </div>
    </div>
</div>

<!-- ===== CHAT IA — SARA ===== -->
<div id="chat-widget" class="fixed bottom-6 right-6 z-[90]">

    <!-- Panel del chat (oculto por defecto) -->
    <div id="chat-panel" class="hidden mb-3 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden" style="width:320px;height:460px;display:none !important;">

        <!-- Header -->
        <div class="flex items-center gap-3 px-4 py-3 flex-shrink-0" style="background:linear-gradient(135deg,#3b2512,#6b4f3a)">
            <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="text-white font-black text-sm">S</span>
            </div>
            <div class="flex-1">
                <p class="font-bold text-white text-sm">Sara — Asistente</p>
                <div class="flex items-center gap-1">
                    <div class="w-2 h-2 rounded-full bg-green-400"></div>
                    <p class="text-white/70 text-xs">En línea ahora</p>
                </div>
            </div>
            <button onclick="cerrarChat()" class="text-white/70 hover:text-white text-lg leading-none">&times;</button>
        </div>

        <!-- Mensajes -->
        <div id="chat-mensajes" class="px-3 py-3 space-y-3 bg-[#f9f7f5]" style="flex:1;overflow-y:auto;min-height:0">
            <div class="flex items-end gap-2">
                <div class="w-7 h-7 rounded-full bg-[#4b3621] flex items-center justify-center flex-shrink-0">
                    <span class="text-white text-xs font-bold">S</span>
                </div>
                <div class="bg-white border border-gray-100 text-gray-800 text-sm px-3 py-2 rounded-2xl rounded-bl-sm shadow-sm" style="max-width:80%;line-height:1.5">
                    👋 ¡Hola! Soy <strong>Sara</strong>.<br>¿En qué te puedo ayudar hoy?
                </div>
            </div>
        </div>

        <!-- Sugerencias -->
        <div class="flex gap-1.5 px-3 py-2 overflow-x-auto border-t bg-white flex-shrink-0">
            <button onclick="preguntaRapida('¿Cómo es el envío?')" class="whitespace-nowrap text-xs px-3 py-1.5 rounded-full border border-[#e8d8c3] bg-[#fdf8f5] text-[#6b4f3a] hover:bg-[#e8d8c3] transition-colors flex-shrink-0">🚚 Envíos</button>
            <button onclick="preguntaRapida('¿Qué tallas tienen?')" class="whitespace-nowrap text-xs px-3 py-1.5 rounded-full border border-[#e8d8c3] bg-[#fdf8f5] text-[#6b4f3a] hover:bg-[#e8d8c3] transition-colors flex-shrink-0">📏 Tallas</button>
            <button onclick="preguntaRapida('¿Cómo puedo pagar?')" class="whitespace-nowrap text-xs px-3 py-1.5 rounded-full border border-[#e8d8c3] bg-[#fdf8f5] text-[#6b4f3a] hover:bg-[#e8d8c3] transition-colors flex-shrink-0">💳 Pagos</button>
            <button onclick="preguntaRapida('¿Cómo hago una devolución?')" class="whitespace-nowrap text-xs px-3 py-1.5 rounded-full border border-[#e8d8c3] bg-[#fdf8f5] text-[#6b4f3a] hover:bg-[#e8d8c3] transition-colors flex-shrink-0">↩️ Devoluciones</button>
        </div>

        <!-- Input -->
        <div class="flex items-center gap-2 px-3 py-3 border-t bg-white flex-shrink-0">
            <input type="text" id="chat-input"
                   class="flex-1 bg-gray-100 rounded-xl px-3 py-2 text-sm outline-none"
                   style="border:1.5px solid #e5e7eb;transition:border-color 0.2s"
                   placeholder="Escribe tu pregunta..."
                   onfocus="this.style.borderColor='#6b4f3a'"
                   onblur="this.style.borderColor='#e5e7eb'"
                   onkeydown="if(event.key==='Enter') enviarMensajeChat()">
            <button onclick="enviarMensajeChat()"
                    class="flex items-center justify-center rounded-xl text-white flex-shrink-0"
                    style="width:38px;height:38px;background:#4b3621;border:none;cursor:pointer">
                <i class="fas fa-paper-plane text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Botón flotante -->
    <button id="chat-toggle-btn" onclick="toggleChat()"
            class="flex items-center justify-center rounded-full shadow-xl relative"
            style="width:56px;height:56px;background:linear-gradient(135deg,#3b2512,#6b4f3a);border:none;cursor:pointer;transition:transform 0.2s"
            onmouseover="this.style.transform='scale(1.1)'"
            onmouseout="this.style.transform='scale(1)'">
        <i class="fas fa-comment-dots text-white text-xl"></i>
        <!-- Badge -->
        <div id="chat-badge" class="absolute flex items-center justify-center rounded-full bg-red-500 text-white font-bold"
             style="width:20px;height:20px;top:-4px;right:-4px;font-size:10px">1</div>
    </button>
</div>

<script src="js/datos.js"></script>
<div id="modal-pago" class="fixed inset-0 bg-black/60 z-[80] flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[92vh] overflow-y-auto"
         style="transform:scale(0.95);transition:transform 0.3s cubic-bezier(.17,.67,.35,1.1);"
         id="pago-box">

        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#4b3621] rounded-xl flex items-center justify-center">
                    <i class="fas fa-lock text-white text-sm"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-800">Finalizar compra</h2>
                    <p class="text-xs text-gray-400">Pago 100% seguro</p>
                </div>
            </div>
            <button onclick="cerrarPago()" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Resumen del pedido -->
        <div class="px-6 py-4 bg-[#fdf8f5] border-b">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-semibold text-gray-700">Tu pedido</span>
                <span class="text-xs text-gray-400" id="pago-items"></span>
            </div>
            <div id="pago-lista" class="space-y-1 mb-3"></div>
            <div class="flex justify-between items-center pt-2 border-t border-[#e8d8c3]">
                <span class="font-bold text-gray-800">Total a pagar</span>
                <span class="font-bold text-xl text-[#4b3621]" id="pago-total"></span>
            </div>
        </div>

        <!-- PASO 1: Elegir método -->
        <div id="paso-metodo" class="px-6 py-5">
            <h3 class="font-bold text-gray-800 mb-1">Elige tu método de pago</h3>
            <p class="text-xs text-gray-400 mb-4">Selecciona cómo quieres pagar</p>

            <div class="space-y-3">
                <!-- Nequi -->
                <div id="card-nequi" class="metodo-card border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-[#6b4f3a] transition-all"
                     onclick="seleccionarMetodo('nequi')">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:linear-gradient(135deg,#6c0eb5,#9b1fe8)">
                            <span class="text-white font-black text-lg">N</span>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-800">Nequi</p>
                            <p class="text-xs text-gray-400">Paga con tu celular desde la app</p>
                            <div class="flex gap-1 mt-1">
                                <span class="text-xs bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full font-medium">Inmediato</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Sin costo</span>
                            </div>
                        </div>
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center metodo-radio">
                            <div class="w-2.5 h-2.5 rounded-full bg-[#6b4f3a] hidden metodo-radio-dot"></div>
                        </div>
                    </div>
                </div>

                <!-- Bancolombia -->
                <div id="card-bancolombia" class="metodo-card border-2 border-gray-200 rounded-xl p-4 cursor-pointer hover:border-[#6b4f3a] transition-all"
                     onclick="seleccionarMetodo('bancolombia')">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center flex-shrink-0"
                             style="background:linear-gradient(135deg,#fdda00,#f5c400)">
                            <span class="font-black text-lg" style="color:#1a1a1a">B</span>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-gray-800">Bancolombia</p>
                            <p class="text-xs text-gray-400">Transferencia desde tu cuenta</p>
                            <div class="flex gap-1 mt-1">
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium">Transferencia</span>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Seguro</span>
                            </div>
                        </div>
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center metodo-radio">
                            <div class="w-2.5 h-2.5 rounded-full bg-[#6b4f3a] hidden metodo-radio-dot"></div>
                        </div>
                    </div>
                </div>
            </div>

            <button id="btn-continuar-pago" onclick="continuarAPago()"
                    class="w-full mt-5 bg-[#4b3621] text-white py-3 rounded-xl font-semibold hover:bg-[#3b2512] transition-colors opacity-50 cursor-not-allowed"
                    disabled>
                Continuar <i class="fas fa-arrow-right ml-1"></i>
            </button>
        </div>

        <!-- PASO 2: Datos de pago -->
        <div id="paso-datos" class="px-6 py-5 hidden">
            <div class="flex items-center gap-2 mb-4">
                <button onclick="volverAMetodo()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <div>
                    <h3 class="font-bold text-gray-800">Datos de pago</h3>
                    <p class="text-xs text-gray-400">Método: <span id="datos-metodo" class="font-semibold text-[#6b4f3a]"></span></p>
                </div>
            </div>

            <!-- Formulario Nequi -->
            <div id="form-nequi" class="space-y-3">
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:linear-gradient(135deg,#6c0eb5,#9b1fe8)">
                        <span class="text-white font-black">N</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-purple-800">Pago con Nequi</p>
                        <p class="text-xs text-purple-600">Ingresa el número registrado en tu app Nequi</p>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Número de celular Nequi</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">+57</span>
                        <input type="tel" id="nequi-telefono" class="input-field pl-12" placeholder="300 123 4567" maxlength="10">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Nombre del titular</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="text" id="nequi-nombre" class="input-field pl-9" placeholder="Tu nombre completo">
                    </div>
                </div>
                <div class="bg-purple-50 rounded-xl p-3 text-xs text-purple-700">
                    <i class="fas fa-info-circle mr-1"></i>
                    Recibirás una notificación en tu app Nequi para aprobar el pago de <strong id="nequi-monto"></strong>
                </div>
            </div>

            <!-- Formulario Bancolombia -->
            <div id="form-bancolombia" class="space-y-3 hidden">
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3 flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:linear-gradient(135deg,#fdda00,#f5c400)">
                        <span class="font-black" style="color:#1a1a1a">B</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-yellow-800">Transferencia Bancolombia</p>
                        <p class="text-xs text-yellow-700">Ingresa los datos de tu cuenta</p>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Tipo de cuenta</label>
                    <select id="banco-tipo" class="input-field">
                        <option value="">Selecciona el tipo</option>
                        <option value="ahorros">Cuenta de Ahorros</option>
                        <option value="corriente">Cuenta Corriente</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Número de cuenta</label>
                    <div class="relative">
                        <i class="fas fa-university absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="text" id="banco-cuenta" class="input-field pl-9" placeholder="Ej: 123456789">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Nombre del titular</label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="text" id="banco-nombre" class="input-field pl-9" placeholder="Tu nombre completo">
                    </div>
                </div>
                <div class="bg-yellow-50 rounded-xl p-3 text-xs text-yellow-700">
                    <i class="fas fa-info-circle mr-1"></i>
                    Se realizará una transferencia de <strong id="banco-monto"></strong> desde tu cuenta Bancolombia
                </div>
            </div>

            <p id="pago-error" class="text-red-500 text-xs text-center mt-2 hidden"></p>

            <div class="mt-5 bg-gray-50 rounded-xl p-3 flex justify-between items-center mb-4">
                <span class="text-sm text-gray-600">Total a pagar</span>
                <span class="font-bold text-lg text-[#4b3621]" id="datos-total"></span>
            </div>

            <button id="btn-confirmar-pago" onclick="confirmarPago()"
                    class="w-full bg-[#4b3621] text-white py-3 rounded-xl font-semibold hover:bg-[#3b2512] transition-colors">
                <i class="fas fa-check mr-2"></i>Confirmar pago
            </button>
        </div>

        <!-- PASO 3: Confirmación -->
        <div id="paso-confirmacion" class="px-6 py-8 hidden text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check-circle text-green-500 text-4xl"></i>
            </div>
            <h3 class="serif text-2xl font-bold text-gray-800 mb-2">¡Pago exitoso!</h3>
            <p class="text-gray-500 text-sm mb-5">Tu pedido ha sido confirmado y está siendo procesado.</p>

            <div class="bg-[#fdf8f5] rounded-xl p-4 text-left space-y-2 mb-6">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Referencia</span>
                    <span class="font-bold text-[#4b3621]" id="conf-referencia"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Método</span>
                    <span class="font-semibold" id="conf-metodo"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total pagado</span>
                    <span class="font-bold text-green-600" id="conf-total"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Estado</span>
                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-0.5 rounded-full">Confirmado</span>
                </div>
            </div>

            <button onclick="finalizarYCerrar()" class="w-full bg-[#4b3621] text-white py-3 rounded-xl font-semibold hover:bg-[#3b2512] transition-colors">
                <i class="fas fa-store mr-2"></i>Volver a la tienda
            </button>
        </div>

    </div>
</div>

<script src="js/datos.js"></script>
<script src="js/carrito.js"></script>
<script src="js/productos.js"></script>
<script src="js/registro.js"></script>
<script src="js/usuario.js"></script>
<script src="js/admin.js"></script>
<script src="js/app.js"></script>
<script src="js/nav.js"></script>
<script src="js/pago.js"></script>
<script src="js/resenas.js"></script>
<script src="js/historial.js"></script>
<script src="js/chatia.js"></script>
<script>
// Cerrar historial al hacer clic en el fondo
document.getElementById('modal-historial').addEventListener('click', function(e) {
    if (e.target === this) cerrarHistorial();
});

// Modal registro requerido
function mostrarModalRegistroRequerido() {
    document.getElementById('modal-registro-requerido').classList.remove('hidden');
}
document.getElementById('modal-registro-requerido').addEventListener('click', function(e) {
    if (e.target === this) this.classList.add('hidden');
});
</script>
<script>
function toggleWaBubble() {
    const bubble = document.getElementById('wa-bubble');
    bubble.classList.toggle('hidden');
}
// Cerrar burbuja al hacer clic fuera
document.addEventListener('click', function(e) {
    const btn    = document.getElementById('whatsapp-btn');
    const bubble = document.getElementById('wa-bubble');
    if (btn && !btn.contains(e.target)) bubble.classList.add('hidden');
});
</script>
</body>
</html>