<?php
// ============================================================
// controllers/PedidoController.php
// Controlador de Pedidos — Tienda Salinas
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/../models/Pedido.php';

class PedidoController {
    private $model;

    public function __construct() {
        $this->model = new Pedido();
    }

    // POST ?accion=crear  (cliente autenticado)
    public function crear() {
        setJsonHeaders();
        if (!estaAutenticado()) responder(['error' => 'Debes iniciar sesión'], 401);

        $data = json_decode(file_get_contents('php://input'), true);
        if (empty($data['items']) || !is_array($data['items'])) {
            responder(['error' => 'El carrito está vacío'], 400);
        }

        $total = array_reduce($data['items'], function($sum, $item) {
            return $sum + ($item['precio'] * $item['cantidad']);
        }, 0);

        $resultado = $this->model->crear($_SESSION['usuario_id'], $data['items'], $total);
        responder($resultado, isset($resultado['error']) ? 400 : 201);
    }

    // GET ?accion=mis-pedidos  (cliente)
    public function misPedidos() {
        setJsonHeaders();
        if (!estaAutenticado()) responder(['error' => 'Debes iniciar sesión'], 401);
        responder($this->model->obtenerPorUsuario($_SESSION['usuario_id']));
    }

    // GET ?accion=listar  (admin)
    public function listar() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        responder($this->model->obtenerTodos());
    }

    // GET ?accion=detalle&id=5
    public function detalle() {
        setJsonHeaders();
        if (!estaAutenticado()) responder(['error' => 'No autorizado'], 401);
        $id = intval($_GET['id'] ?? 0);
        responder($this->model->obtenerDetalle($id));
    }

    // PUT ?accion=estado&id=5  (admin)
    public function cambiarEstado() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        $id   = intval($_GET['id'] ?? 0);
        $data = json_decode(file_get_contents('php://input'), true);
        if (empty($data['estado'])) responder(['error' => 'Estado requerido'], 400);
        responder($this->model->cambiarEstado($id, $data['estado']));
    }
}

// ── Router ──────────────────────────────────────────────────
$controller = new PedidoController();
$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'crear':       $controller->crear();         break;
    case 'mis-pedidos': $controller->misPedidos();    break;
    case 'listar':      $controller->listar();        break;
    case 'detalle':     $controller->detalle();       break;
    case 'estado':      $controller->cambiarEstado(); break;
    default: responder(['error' => 'Acción no encontrada'], 404);
}
?>
