<?php
// ============================================================
// controllers/UsuarioController.php
// Controlador de Usuarios — Tienda Salinas
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $model;

    public function __construct() {
        $this->model = new Usuario();
    }

    // POST /controllers/UsuarioController.php?accion=registrar
    public function registrar() {
        setJsonHeaders();
        $data = json_decode(file_get_contents('php://input'), true);

        $campos = ['nombre','apellido','correo','telefono','ciudad','cp','direccion','password'];
        foreach ($campos as $campo) {
            if (empty($data[$campo])) {
                responder(['error' => "El campo '$campo' es obligatorio"], 400);
            }
        }

        if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            responder(['error' => 'Correo inválido'], 400);
        }
        if (strlen($data['password']) < 8) {
            responder(['error' => 'La contraseña debe tener mínimo 8 caracteres'], 400);
        }

        $resultado = $this->model->registrar(
            $data['nombre'], $data['apellido'], $data['correo'],
            $data['telefono'], $data['ciudad'], $data['cp'],
            $data['direccion'], $data['password']
        );

        if (isset($resultado['error'])) {
            responder($resultado, 400);
        }

        responder(['success' => true, 'mensaje' => '¡Cuenta creada exitosamente!'], 201);
    }

    // POST /controllers/UsuarioController.php?accion=login
    public function login() {
        setJsonHeaders();
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['correo']) || empty($data['password'])) {
            responder(['error' => 'Correo y contraseña son obligatorios'], 400);
        }

        // Login de administrador
        if ($data['rol'] === 'admin') {
            if ($data['correo'] === ADMIN_EMAIL && $data['password'] === ADMIN_PASS) {
                $_SESSION['rol']    = 'admin';
                $_SESSION['nombre'] = 'Administrador';
                responder(['success' => true, 'rol' => 'admin', 'nombre' => 'Administrador']);
            }
            responder(['error' => 'Credenciales de administrador incorrectas'], 401);
        }

        // Login de cliente
        $resultado = $this->model->login($data['correo'], $data['password']);
        if (isset($resultado['error'])) {
            responder($resultado, 401);
        }

        $u = $resultado['usuario'];
        $_SESSION['usuario_id'] = $u['id_usuario'];
        $_SESSION['nombre']     = $u['nombre'] . ' ' . $u['apellido'];
        $_SESSION['rol']        = $u['rol_nombre'];

        responder([
            'success' => true,
            'rol'     => $u['rol_nombre'],
            'nombre'  => $u['nombre'] . ' ' . $u['apellido'],
            'id'      => $u['id_usuario']
        ]);
    }

    // GET /controllers/UsuarioController.php?accion=listar  (solo admin)
    public function listar() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        responder($this->model->obtenerTodos());
    }

    // POST /controllers/UsuarioController.php?accion=logout
    public function logout() {
        setJsonHeaders();
        session_destroy();
        responder(['success' => true, 'mensaje' => 'Sesión cerrada']);
    }

    // PUT /controllers/UsuarioController.php?accion=actualizar
    public function actualizar() {
        setJsonHeaders();
        if (!estaAutenticado()) responder(['error' => 'No autorizado'], 403);
        $data = json_decode(file_get_contents('php://input'), true);
        $ok = $this->model->actualizar(
            $_SESSION['usuario_id'],
            $data['nombre'], $data['apellido'],
            $data['telefono'], $data['ciudad'], $data['direccion']
        );
        responder($ok ? ['success' => true] : ['error' => 'Error al actualizar']);
    }
}

// ── Router simple ──────────────────────────────────────────────
$controller = new UsuarioController();
$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'registrar': $controller->registrar(); break;
    case 'login':     $controller->login();     break;
    case 'listar':    $controller->listar();    break;
    case 'logout':    $controller->logout();    break;
    case 'actualizar':$controller->actualizar();break;
    default: responder(['error' => 'Acción no encontrada'], 404);
}
?>
