<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoluciones — Salinas Original</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/salinas.css">
    <style>
        .paso-devolucion { counter-increment: paso; }
        .paso-devolucion::before {
            content: counter(paso);
            display: flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 50%;
            background: #4b3621; color: white;
            font-weight: 700; font-size: 0.85rem;
            flex-shrink: 0;
        }
        .pasos-lista { counter-reset: paso; }
        .input-field { width:100%; padding:0.7rem 1rem; border:1.5px solid #e5e7eb; border-radius:0.75rem; font-size:0.875rem; outline:none; transition:border-color 0.2s,box-shadow 0.2s; background:#fafafa; color:#1f2937; }
        .input-field:focus { border-color:#6b4f3a; box-shadow:0 0 0 3px rgba(107,79,58,0.12); background:white; }
        .btn-primary { padding:0.8rem 2rem; background:#4b3621; color:white; border-radius:0.75rem; font-weight:600; font-size:0.9rem; cursor:pointer; transition:background 0.2s; border:none; }
        .btn-primary:hover { background:#3b2512; }
    </style>
</head>
<body class="bg-[#f5f5f5]">

<!-- NAVBAR -->
<div class="bg-white shadow-sm sticky top-0 z-30">
    <div class="max-w-5xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2">
            <div class="bg-[#4b3621] text-white w-10 h-10 flex items-center justify-center rounded-lg font-bold text-lg">S</div>
            <div>
                <p class="font-bold tracking-widest" style="font-family:'DM Sans',sans-serif">SALINAS</p>
                <p class="text-xs text-gray-500">ORIGINAL</p>
            </div>
        </a>
        <a href="index.php" class="text-sm text-[#6b4f3a] font-semibold hover:underline">
            <i class="fas fa-arrow-left mr-1"></i>Volver a la tienda
        </a>
    </div>
</div>

<!-- HERO -->
<div style="background:linear-gradient(135deg,#3b2512 0%,#6b4f3a 60%,#9b7558 100%)" class="py-14 text-center text-white">
    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-undo text-white text-2xl"></i>
    </div>
    <h1 class="text-3xl font-bold mb-2" style="font-family:'Playfair Display',serif">Devoluciones y Cambios</h1>
    <p class="text-white/70 text-sm max-w-md mx-auto">Tu satisfacción es nuestra prioridad. Tienes hasta <strong class="text-white">30 días</strong> para devolver o cambiar tu producto.</p>
</div>

<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="grid md:grid-cols-2 gap-8">

        <!-- COLUMNA IZQUIERDA: Política -->
        <div class="space-y-6">

            <!-- Condiciones -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-clipboard-list text-[#6b4f3a]"></i> Condiciones
                </h2>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">El producto debe estar en su estado original, sin uso y con etiquetas.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">Tienes hasta <strong>30 días</strong> desde la fecha de entrega para solicitar la devolución.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">Debes presentar el número de pedido o comprobante de compra.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">El reembolso se procesa en <strong>3 a 5 días hábiles</strong> tras recibir el producto.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-times text-red-500 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">No aplica para productos en promoción marcados como <strong>"Venta final"</strong>.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-times text-red-500 text-xs"></i>
                        </div>
                        <p class="text-sm text-gray-600">No aplica para productos con signos de uso, lavado o daño por el cliente.</p>
                    </div>
                </div>
            </div>

            <!-- Pasos -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-list-ol text-[#6b4f3a]"></i> ¿Cómo hacer una devolución?
                </h2>
                <div class="pasos-lista space-y-4">
                    <div class="paso-devolucion flex items-start gap-3">
                        <p class="text-sm text-gray-600 pt-1">Completa el formulario de solicitud con tu número de pedido y motivo.</p>
                    </div>
                    <div class="paso-devolucion flex items-start gap-3">
                        <p class="text-sm text-gray-600 pt-1">Recibirás un correo de confirmación con las instrucciones de envío.</p>
                    </div>
                    <div class="paso-devolucion flex items-start gap-3">
                        <p class="text-sm text-gray-600 pt-1">Empaca el producto en su embalaje original y envíalo a nuestra dirección.</p>
                    </div>
                    <div class="paso-devolucion flex items-start gap-3">
                        <p class="text-sm text-gray-600 pt-1">Una vez recibido y verificado, procesamos tu reembolso o cambio.</p>
                    </div>
                </div>
            </div>

            <!-- Tipos de devolución -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl shadow-sm p-5 text-center">
                    <div class="w-12 h-12 bg-[#fdf8f5] rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-exchange-alt text-[#6b4f3a] text-xl"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-sm mb-1">Cambio de talla</p>
                    <p class="text-xs text-gray-500">Cambia por la talla correcta sin costo adicional.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 text-center">
                    <div class="w-12 h-12 bg-[#fdf8f5] rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-dollar-sign text-[#6b4f3a] text-xl"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-sm mb-1">Reembolso</p>
                    <p class="text-xs text-gray-500">Devolvemos el dinero al método de pago original.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 text-center">
                    <div class="w-12 h-12 bg-[#fdf8f5] rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-box text-[#6b4f3a] text-xl"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-sm mb-1">Cambio de producto</p>
                    <p class="text-xs text-gray-500">Elige otro producto de igual o mayor valor.</p>
                </div>
                <div class="bg-white rounded-2xl shadow-sm p-5 text-center">
                    <div class="w-12 h-12 bg-[#fdf8f5] rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-tag text-[#6b4f3a] text-xl"></i>
                    </div>
                    <p class="font-bold text-gray-800 text-sm mb-1">Crédito en tienda</p>
                    <p class="text-xs text-gray-500">Recibe un cupón para usar en tu próxima compra.</p>
                </div>
            </div>

            <!-- Contacto -->
            <div class="bg-[#fdf8f5] border border-[#e8d8c3] rounded-2xl p-5">
                <h3 class="font-bold text-gray-800 mb-3 text-sm">¿Tienes dudas?</h3>
                <div class="space-y-2">
                    <a href="https://wa.me/573213518317?text=Hola%2C%20quiero%20hacer%20una%20devoluci%C3%B3n"
                       target="_blank"
                       class="flex items-center gap-3 text-sm text-gray-600 hover:text-[#6b4f3a] transition-colors">
                        <div class="w-8 h-8 bg-[#25D366] rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-white text-sm"></i>
                        </div>
                        <span>WhatsApp: <strong>+57 321 351 8317</strong></span>
                    </a>
                    <div class="flex items-center gap-3 text-sm text-gray-600">
                        <div class="w-8 h-8 bg-[#e8d8c3] rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-[#6b4f3a] text-sm"></i>
                        </div>
                        <span>Lunes a Sábado, 8am – 6pm</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: Formulario -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                <h2 class="font-bold text-lg text-gray-800 mb-1 flex items-center gap-2">
                    <i class="fas fa-file-alt text-[#6b4f3a]"></i> Solicitar devolución
                </h2>
                <p class="text-gray-400 text-xs mb-5">Completa el formulario y te contactaremos en menos de 24 horas.</p>

                <!-- Formulario -->
                <div id="form-devolucion" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Número de pedido *</label>
                        <div class="relative">
                            <i class="fas fa-hashtag absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="text" id="dev-pedido" class="input-field pl-9" placeholder="Ej: #0001">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Tu nombre *</label>
                        <div class="relative">
                            <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="text" id="dev-nombre" class="input-field pl-9" placeholder="Nombre completo">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Correo electrónico *</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="email" id="dev-correo" class="input-field pl-9" placeholder="tu@correo.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Producto a devolver *</label>
                        <div class="relative">
                            <i class="fas fa-box absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="text" id="dev-producto" class="input-field pl-9" placeholder="Nombre del producto">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Tipo de solicitud *</label>
                        <select id="dev-tipo" class="input-field">
                            <option value="">Selecciona una opción</option>
                            <option value="cambio-talla">Cambio de talla</option>
                            <option value="cambio-producto">Cambio de producto</option>
                            <option value="reembolso">Reembolso de dinero</option>
                            <option value="credito">Crédito en tienda</option>
                            <option value="defecto">Producto defectuoso</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Motivo *</label>
                        <textarea id="dev-motivo" class="input-field resize-none" rows="3"
                            placeholder="Describe el motivo de tu devolución..."></textarea>
                    </div>

                    <!-- Talla nueva (solo si es cambio de talla) -->
                    <div id="campo-talla" class="hidden">
                        <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Talla deseada</label>
                        <div class="flex gap-2">
                            <?php foreach(['XS','S','M','L','XL','XXL'] as $t): ?>
                            <button type="button" onclick="seleccionarTallaDevolucion('<?= $t ?>', this)"
                                class="talla-dev flex-1 py-2 border-2 border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:border-[#6b4f3a] transition-colors">
                                <?= $t ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="dev-talla">
                    </div>

                    <p id="dev-error" class="text-red-500 text-xs hidden"></p>

                    <button onclick="enviarSolicitud()" class="btn-primary w-full">
                        <i class="fas fa-paper-plane mr-2"></i>Enviar solicitud
                    </button>
                </div>

                <!-- Éxito -->
                <div id="devolucion-exito" class="hidden text-center py-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2">¡Solicitud enviada!</h3>
                    <p class="text-gray-500 text-sm mb-1">Hemos recibido tu solicitud de devolución.</p>
                    <p class="text-gray-400 text-xs mb-5">Te contactaremos en menos de <strong>24 horas hábiles</strong> al correo registrado.</p>
                    <div class="bg-[#fdf8f5] rounded-xl p-4 text-left space-y-2 mb-5">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Pedido</span>
                            <span class="font-bold text-[#4b3621]" id="conf-pedido-num"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tipo</span>
                            <span class="font-semibold" id="conf-tipo-dev"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Estado</span>
                            <span class="bg-amber-100 text-amber-700 text-xs font-semibold px-2 py-0.5 rounded-full">En revisión</span>
                        </div>
                    </div>
                    <a href="index.php" class="btn-primary inline-block">
                        <i class="fas fa-store mr-2"></i>Volver a la tienda
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Footer simple -->
<div class="bg-[#3b2512] text-white/60 text-center text-xs py-5 mt-10">
    © 2024 Salinas Original — Todos los derechos reservados
</div>

<script>
const tiposLabel = {
    'cambio-talla':    'Cambio de talla',
    'cambio-producto': 'Cambio de producto',
    'reembolso':       'Reembolso de dinero',
    'credito':         'Crédito en tienda',
    'defecto':         'Producto defectuoso',
};

// Prellenar número de pedido si viene por URL
const urlParams = new URLSearchParams(window.location.search);
const pedidoURL = urlParams.get('pedido');
if (pedidoURL) {
    document.getElementById('dev-pedido').value = pedidoURL;
}

// Mostrar campo de talla si aplica
document.getElementById('dev-tipo').addEventListener('change', function() {
    const campo = document.getElementById('campo-talla');
    campo.classList.toggle('hidden', this.value !== 'cambio-talla');
});

function seleccionarTallaDevolucion(talla, btn) {
    document.querySelectorAll('.talla-dev').forEach(b => {
        b.classList.remove('border-[#6b4f3a]', 'bg-[#6b4f3a]', 'text-white');
        b.classList.add('border-gray-200', 'text-gray-600');
    });
    btn.classList.add('border-[#6b4f3a]', 'bg-[#6b4f3a]', 'text-white');
    btn.classList.remove('border-gray-200', 'text-gray-600');
    document.getElementById('dev-talla').value = talla;
}

function enviarSolicitud() {
    const pedido   = document.getElementById('dev-pedido').value.trim();
    const nombre   = document.getElementById('dev-nombre').value.trim();
    const correo   = document.getElementById('dev-correo').value.trim();
    const producto = document.getElementById('dev-producto').value.trim();
    const tipo     = document.getElementById('dev-tipo').value;
    const motivo   = document.getElementById('dev-motivo').value.trim();
    const error    = document.getElementById('dev-error');

    if (!pedido)   { error.textContent = 'Ingresa el número de pedido.';       error.classList.remove('hidden'); return; }
    if (!nombre)   { error.textContent = 'Ingresa tu nombre.';                 error.classList.remove('hidden'); return; }
    if (!correo || !correo.includes('@')) { error.textContent = 'Ingresa un correo válido.'; error.classList.remove('hidden'); return; }
    if (!producto) { error.textContent = 'Ingresa el nombre del producto.';    error.classList.remove('hidden'); return; }
    if (!tipo)     { error.textContent = 'Selecciona el tipo de solicitud.';   error.classList.remove('hidden'); return; }
    if (!motivo || motivo.length < 10) { error.textContent = 'Describe el motivo (mínimo 10 caracteres).'; error.classList.remove('hidden'); return; }
    if (tipo === 'cambio-talla' && !document.getElementById('dev-talla').value) {
        error.textContent = 'Selecciona la talla deseada.';
        error.classList.remove('hidden'); return;
    }
    error.classList.add('hidden');

    // Simular envío
    const btn = document.querySelector('#form-devolucion button[onclick="enviarSolicitud()"]');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando...';
    btn.disabled  = true;

    setTimeout(() => {
        document.getElementById('conf-pedido-num').textContent = pedido;
        document.getElementById('conf-tipo-dev').textContent   = tiposLabel[tipo];
        document.getElementById('form-devolucion').classList.add('hidden');
        document.getElementById('devolucion-exito').classList.remove('hidden');
    }, 1500);
}
</script>
</body>
</html>
