<?php
// ============================================================
// public/login.php
// Página de inicio de sesión — Tienda Salinas
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';

// Si ya hay sesión activa, redirigir
if (estaAutenticado()) {
    header('Location: index.php');
    exit;
}

// Procesar login si viene por POST
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($correo) || empty($password)) {
        $error = 'Completa todos los campos.';
    } else {
        // Verificar si es admin
        if ($correo === ADMIN_EMAIL && $password === ADMIN_PASS) {
            $_SESSION['usuario_id'] = 0;
            $_SESSION['nombre'] = 'Administrador';
            $_SESSION['rol'] = 'admin';
            header('Location: admin.php');
            exit;
        }
        
        // Verificar cliente en BD
        require_once __DIR__ . '/../models/Usuario.php';
        try {
            $usuarioModel = new Usuario();
            $resultado = $usuarioModel->login($correo, $password);
        } catch (Exception $e) {
            $error = 'No se puede conectar a la base de datos. Verifica que MySQL esté activo.';
            $resultado = ['error' => $error];
        }
        
        if (isset($resultado['error'])) {
            $error = $resultado['error'];
        } else {
            $u = $resultado['usuario'];
            $_SESSION['usuario_id'] = $u['id_usuario'];
            $_SESSION['nombre']     = $u['nombre'] . ' ' . $u['apellido'];
            $_SESSION['rol']        = $u['rol_nombre'];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar — Salinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #3b2512 0%, #6b4f3a 45%, #c9a98a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card { background: white; border-radius: 1.5rem; box-shadow: 0 25px 60px rgba(0,0,0,0.3); width: 100%; max-width: 420px; overflow: hidden; }
        .login-header { background: linear-gradient(135deg, #3b2512, #6b4f3a); padding: 2rem; text-align: center; color: white; position: relative; }
        .input-field { width:100%;padding:0.7rem 1rem;border:1.5px solid #e5e7eb;border-radius:0.75rem;font-size:0.875rem;outline:none;transition:border-color 0.2s,box-shadow 0.2s;background:#fafafa;color:#1f2937; }
        .input-field:focus { border-color:#6b4f3a;box-shadow:0 0 0 3px rgba(107,79,58,0.12);background:white; }
        .btn-primary { width:100%;padding:0.8rem;background:#4b3621;color:white;border-radius:0.75rem;font-weight:600;font-size:0.9rem;cursor:pointer;transition:background 0.2s,transform 0.1s;border:none; }
        .btn-primary:hover { background:#3b2512; }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <a href="index.php" class="absolute top-4 left-4 text-white/60 hover:text-white text-sm transition-colors">
                <i class="fas fa-arrow-left mr-1"></i> Volver
            </a>
            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                <span class="text-white font-bold text-2xl serif">S</span>
            </div>
            <h1 class="serif text-2xl font-bold">SALINAS</h1>
            <p class="text-white/60 text-sm tracking-widest">ORIGINAL</p>
        </div>

        <div class="p-7">
            <h2 class="font-bold text-lg text-gray-800 mb-1">Bienvenido</h2>
            <p class="text-gray-400 text-sm mb-5">Ingresa tus datos para continuar</p>

            <form method="POST" action="login.php" class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Correo electrónico</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="email" name="correo" class="input-field pl-9" placeholder="tu@correo.com" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1 uppercase tracking-wide">Contraseña</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                        <input type="password" name="password" id="l-pass" class="input-field pl-9 pr-9" placeholder="••••••••" required>
                        <button type="button" onclick="togglePass()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500">
                            <i class="fas fa-eye text-sm" id="eye-icon"></i>
                        </button>
                    </div>
                </div>
                
                <?php if ($error): ?>
                <p class="text-red-500 text-xs text-center"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>
                
                <button type="submit" class="btn-primary">
                    <i class="fas fa-sign-in-alt mr-2"></i>Ingresar
                </button>
            </form>

<p class="text-center text-xs text-gray-400 mt-5">
                ¿Primera vez?
                <a href="registro.php" class="text-[#6b4f3a] font-semibold hover:underline">Crea tu cuenta</a>
            </p>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('l-pass');
            const icon  = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
