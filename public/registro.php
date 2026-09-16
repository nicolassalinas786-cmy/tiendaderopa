<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once dirname(__DIR__) . '/config/database.php';

// Si ya hay sesión activa, redirigir según rol
if (isset($_SESSION['rol'])) {
    header('Location: ' . ($_SESSION['rol'] === 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

$error   = '';
$exito   = false;
$nombre_reg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../models/Usuario.php';

    $nombre    = trim($_POST['nombre']    ?? '');
    $apellido  = trim($_POST['apellido']  ?? '');
    $correo    = trim($_POST['correo']    ?? '');
    $telefono  = trim($_POST['telefono']  ?? '');
    $ciudad    = trim($_POST['ciudad']    ?? '');
    $cp        = trim($_POST['cp']        ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$nombre || !$apellido || !$correo || !$telefono || !$ciudad || !$cp || !$direccion || !$password) {
        $error = 'Completa todos los campos.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo electrónico no válido.';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener mínimo 8 caracteres.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $model     = new Usuario();
            $resultado = $model->registrar($nombre, $apellido, $correo, $telefono, $ciudad, $cp, $direccion, $password);
            if (isset($resultado['error'])) {
                $error = $resultado['error'];
            } else {
                $exito      = true;
                $nombre_reg = $nombre;
            }
        } catch (Exception $e) {
            $error = 'No se puede conectar a la base de datos. Verifica que MySQL esté activo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta — Salinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
        .serif { font-family: 'Playfair Display', serif; }
        body { min-height: 100vh; background: linear-gradient(135deg, #3b2512 0%, #6b4f3a 45%, #c9a98a 100%); display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .card { background: white; border-radius: 1.5rem; box-shadow: 0 25px 60px rgba(0,0,0,0.3); width: 100%; max-width: 520px; overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #3b2512, #6b4f3a); padding: 1.75rem 2rem; color: white; position: relative; }
        .input-field { width:100%; padding:0.7rem 1rem; border:1.5px solid #e5e7eb; border-radius:0.75rem; font-size:0.875rem; outline:none; transition:border-color 0.2s,box-shadow 0.2s; background:#fafafa; color:#1f2937; }
        .input-field:focus { border-color:#6b4f3a; box-shadow:0 0 0 3px rgba(107,79,58,0.12); background:white; }
        .btn-primary { width:100%; padding:0.85rem; background:#4b3621; color:white; border-radius:0.75rem; font-weight:600; font-size:0.9rem; cursor:pointer; transition:background 0.2s; border:none; }
        .btn-primary:hover { background:#3b2512; }
        label { display:block; font-size:0.7rem; font-weight:700; color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.3rem; }
        .paso-dot { width:28px; height:28px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.7rem; font-weight:700; transition:all 0.3s; }
        .paso-linea { flex:1; height:2px; transition:background 0.3s; }
    </style>
</head>
<body>
<div class="card">
    <!-- Header -->
    <div class="card-header">
        <a href="login.php" class="absolute top-4 left-4 text-white/60 hover:text-white text-sm transition-colors">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
        <div class="text-center">
            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-2">
                <span class="text-white font-bold text-xl serif">S</span>
            </div>
            <h1 class="serif text-xl font-bold">SALINAS</h1>
            <p class="text-white/60 text-xs tracking-widest">ORIGINAL</p>
        </div>
    </div>

    <div class="p-7">
        <?php if ($exito): ?>
        <!-- ÉXITO -->
        <div class="text-center py-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h2 class="serif text-2xl font-bold mb-2">¡Cuenta creada!</h2>
            <p class="text-gray-500 text-sm mb-1">Bienvenido, <strong><?= htmlspecialchars($nombre_reg) ?></strong> 🎉</p>
            <p class="text-gray-400 text-xs mb-6">Tu cuenta fue creada exitosamente. Ahora puedes iniciar sesión.</p>
            <a href="login.php" class="btn-primary inline-block text-center no-underline">
                <i class="fas fa-sign-in-alt mr-2"></i>Iniciar sesión
            </a>
        </div>

        <?php else: ?>
        <!-- FORMULARIO -->
        <h2 class="font-bold text-lg text-gray-800 mb-1">Crea tu cuenta</h2>
        <p class="text-gray-400 text-sm mb-5">Completa los datos para registrarte</p>

        <!-- Indicador de pasos -->
        <div class="flex items-center mb-6" id="indicador">
            <div class="paso-dot" id="dot-1" style="background:#6b4f3a;color:white">1</div>
            <div class="paso-linea" id="line-1" style="background:#e5e7eb"></div>
            <div class="paso-dot" id="dot-2" style="background:#e5e7eb;color:#9ca3af">2</div>
            <div class="paso-linea" id="line-2" style="background:#e5e7eb"></div>
            <div class="paso-dot" id="dot-3" style="background:#e5e7eb;color:#9ca3af">3</div>
        </div>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl px-4 py-3 mb-4">
            <i class="fas fa-exclamation-circle mr-1"></i><?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="registro.php" id="form-registro">
            <!-- PASO 1: Datos personales -->
            <div id="paso-1">
                <p class="text-xs text-gray-400 mb-4">Paso 1 de 3 — Datos personales</p>
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label>Nombre</label>
                            <input type="text" name="nombre" id="r-nombre" class="input-field" placeholder="Carlos" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
                        </div>
                        <div>
                            <label>Apellido</label>
                            <input type="text" name="apellido" id="r-apellido" class="input-field" placeholder="García" value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>">
                        </div>
                    </div>
                    <div>
                        <label>Correo electrónico</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="email" name="correo" id="r-email" class="input-field pl-9" placeholder="tu@correo.com" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
                        </div>
                    </div>
                    <div>
                        <label>Teléfono</label>
                        <div class="relative">
                            <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="tel" name="telefono" id="r-telefono" class="input-field pl-9" placeholder="+57 300 123 4567" value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>">
                        </div>
                    </div>
                    <p id="error-paso1" class="text-red-500 text-xs hidden"></p>
                    <button type="button" onclick="irPaso(2)" class="btn-primary">Continuar <i class="fas fa-arrow-right ml-1"></i></button>
                </div>
            </div>

            <!-- PASO 2: Contraseña -->
            <div id="paso-2" class="hidden">
                <p class="text-xs text-gray-400 mb-4">Paso 2 de 3 — Seguridad</p>
                <div class="space-y-3">
                    <div>
                        <label>Contraseña</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="password" name="password" id="r-pass" class="input-field pl-9 pr-9" placeholder="Mínimo 8 caracteres" oninput="checkStrength(this.value)">
                            <button type="button" onclick="togglePass('r-pass',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-eye text-sm"></i></button>
                        </div>
                        <div class="flex gap-1 mt-1.5">
                            <div id="sb1" class="flex-1 h-1 rounded bg-gray-200"></div>
                            <div id="sb2" class="flex-1 h-1 rounded bg-gray-200"></div>
                            <div id="sb3" class="flex-1 h-1 rounded bg-gray-200"></div>
                            <div id="sb4" class="flex-1 h-1 rounded bg-gray-200"></div>
                        </div>
                        <p id="strength-label" class="text-xs text-gray-400 mt-0.5"></p>
                    </div>
                    <div>
                        <label>Confirmar contraseña</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="password" name="password2" id="r-pass2" class="input-field pl-9 pr-9" placeholder="Repite tu contraseña">
                            <button type="button" onclick="togglePass('r-pass2',this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-eye text-sm"></i></button>
                        </div>
                    </div>
                    <p id="error-paso2" class="text-red-500 text-xs hidden"></p>
                    <div class="flex gap-3">
                        <button type="button" onclick="irPaso(1)" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-gray-500 text-sm"><i class="fas fa-arrow-left mr-1"></i>Atrás</button>
                        <button type="button" onclick="irPaso(3)" class="flex-1 btn-primary" style="width:auto">Continuar <i class="fas fa-arrow-right ml-1"></i></button>
                    </div>
                </div>
            </div>

            <!-- PASO 3: Dirección -->
            <div id="paso-3" class="hidden">
                <p class="text-xs text-gray-400 mb-4">Paso 3 de 3 — Dirección de envío</p>
                <div class="space-y-3">
                    <div>
                        <label>Dirección</label>
                        <div class="relative">
                            <i class="fas fa-map-marker-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                            <input type="text" name="direccion" id="r-direccion" class="input-field pl-9" placeholder="Calle y número" value="<?= htmlspecialchars($_POST['direccion'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label>Ciudad</label>
                            <input type="text" name="ciudad" id="r-ciudad" class="input-field" placeholder="Bogotá" value="<?= htmlspecialchars($_POST['ciudad'] ?? '') ?>">
                        </div>
                        <div>
                            <label>Código postal</label>
                            <input type="text" name="cp" id="r-cp" class="input-field" placeholder="110111" value="<?= htmlspecialchars($_POST['cp'] ?? '') ?>">
                        </div>
                    </div>
                    <label class="flex items-start gap-2 text-xs text-gray-500 cursor-pointer font-normal normal-case tracking-normal">
                        <input type="checkbox" name="terminos" id="r-terminos" class="mt-0.5 accent-[#6b4f3a]">
                        <span>Acepto los <a href="#" class="text-[#6b4f3a]">términos y condiciones</a> y la <a href="#" class="text-[#6b4f3a]">política de privacidad</a></span>
                    </label>
                    <p id="error-paso3" class="text-red-500 text-xs hidden"></p>
                    <div class="flex gap-3">
                        <button type="button" onclick="irPaso(2)" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-gray-500 text-sm"><i class="fas fa-arrow-left mr-1"></i>Atrás</button>
                        <button type="submit" class="flex-1 btn-primary" style="width:auto" onclick="return validarPaso3()">Crear cuenta</button>
                    </div>
                </div>
            </div>
        </form>

        <p class="text-center text-xs text-gray-400 mt-5">
            ¿Ya tienes cuenta? <a href="login.php" class="text-[#6b4f3a] font-semibold hover:underline">Inicia sesión</a>
        </p>
        <?php endif; ?>
    </div>
</div>

<script>
let pasoActual = 1;

function irPaso(n) {
    // Validar antes de avanzar
    if (n > pasoActual) {
        if (!validarPasoActual()) return;
    }
    document.getElementById('paso-' + pasoActual).classList.add('hidden');
    pasoActual = n;
    document.getElementById('paso-' + pasoActual).classList.remove('hidden');
    actualizarIndicador(n);
}

function validarPasoActual() {
    if (pasoActual === 1) {
        const n  = document.getElementById('r-nombre').value.trim();
        const ap = document.getElementById('r-apellido').value.trim();
        const em = document.getElementById('r-email').value.trim();
        const t  = document.getElementById('r-telefono').value.trim();
        const err = document.getElementById('error-paso1');
        if (!n || !ap || !em || !t) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return false; }
        if (!em.includes('@'))       { err.textContent = 'Correo no válido.'; err.classList.remove('hidden'); return false; }
        err.classList.add('hidden');
    }
    if (pasoActual === 2) {
        const p  = document.getElementById('r-pass').value;
        const p2 = document.getElementById('r-pass2').value;
        const err = document.getElementById('error-paso2');
        if (p.length < 8) { err.textContent = 'Mínimo 8 caracteres.'; err.classList.remove('hidden'); return false; }
        if (p !== p2)     { err.textContent = 'Las contraseñas no coinciden.'; err.classList.remove('hidden'); return false; }
        err.classList.add('hidden');
    }
    return true;
}

function validarPaso3() {
    const d   = document.getElementById('r-direccion').value.trim();
    const ci  = document.getElementById('r-ciudad').value.trim();
    const cp  = document.getElementById('r-cp').value.trim();
    const t   = document.getElementById('r-terminos').checked;
    const err = document.getElementById('error-paso3');
    if (!d || !ci || !cp) { err.textContent = 'Completa todos los campos.'; err.classList.remove('hidden'); return false; }
    if (!t) { err.textContent = 'Acepta los términos y condiciones.'; err.classList.remove('hidden'); return false; }
    err.classList.add('hidden');
    return true;
}

function actualizarIndicador(paso) {
    for (let i = 1; i <= 3; i++) {
        const d = document.getElementById('dot-' + i);
        if (i < paso) {
            d.style.background = '#6b4f3a'; d.style.color = 'white';
            d.innerHTML = '<i class="fas fa-check" style="font-size:9px"></i>';
        } else if (i === paso) {
            d.style.background = '#6b4f3a'; d.style.color = 'white'; d.textContent = i;
        } else {
            d.style.background = '#e5e7eb'; d.style.color = '#9ca3af'; d.textContent = i;
        }
    }
    document.getElementById('line-1').style.background = paso > 1 ? '#6b4f3a' : '#e5e7eb';
    document.getElementById('line-2').style.background = paso > 2 ? '#6b4f3a' : '#e5e7eb';
}

function checkStrength(v) {
    let s = 0;
    if (v.length >= 8) s++;
    if (/[A-Z]/.test(v)) s++;
    if (/[0-9]/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    const c  = ['','#ef4444','#f97316','#eab308','#22c55e'];
    const l  = ['','Débil','Regular','Buena','Excelente'];
    const lc = ['','text-red-500','text-orange-500','text-yellow-500','text-green-500'];
    for (let i = 1; i <= 4; i++)
        document.getElementById('sb' + i).style.background = i <= s ? c[s] : '#e5e7eb';
    const lb = document.getElementById('strength-label');
    lb.textContent = v.length > 0 ? (l[s] || 'Débil') : '';
    lb.className = 'text-xs mt-0.5 ' + (lc[s] || 'text-red-500');
}

function togglePass(id, btn) {
    const inp  = document.getElementById(id);
    const icon = btn.querySelector('i');
    if (inp.type === 'password') { inp.type = 'text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { inp.type = 'password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
}

// Si hubo error PHP, mostrar el paso correcto
<?php if ($error && $_SERVER['REQUEST_METHOD'] === 'POST'): ?>
// Mostrar paso 3 si el error fue en el envío final
document.getElementById('paso-1').classList.add('hidden');
document.getElementById('paso-2').classList.add('hidden');
document.getElementById('paso-3').classList.remove('hidden');
pasoActual = 3;
actualizarIndicador(3);
<?php endif; ?>
</script>
</body>
</html>
