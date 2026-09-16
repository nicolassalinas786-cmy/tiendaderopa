<?php
// ============================================================
// controllers/ProductoController.php
// Controlador de Productos — Tienda Salinas
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/../models/Producto.php';

class ProductoController {
    private $model;

    public function __construct() {
        $this->model = new Producto();
    }

    // GET ?accion=listar  o  ?accion=listar&categoria=buzos
    public function listar() {
        setJsonHeaders();
        $categoria = $_GET['categoria'] ?? null;
        if ($categoria && $categoria !== 'todos') {
            responder($this->model->obtenerPorCategoria($categoria));
        }
        responder($this->model->obtenerTodos());
    }

    // GET ?accion=buscar&q=texto
    public function buscar() {
        setJsonHeaders();
        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 2) responder(['error' => 'Escribe al menos 2 caracteres'], 400);
        responder($this->model->buscar($q));
    }

    // GET ?accion=detalle&id=5
    public function detalle() {
        setJsonHeaders();
        $id = intval($_GET['id'] ?? 0);
        if (!$id) responder(['error' => 'ID inválido'], 400);
        $prod = $this->model->obtenerPorId($id);
        if (!$prod) responder(['error' => 'Producto no encontrado'], 404);
        responder($prod);
    }

    // POST ?accion=crear  (solo admin)
    public function crear() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        $data = json_decode(file_get_contents('php://input'), true);

        foreach (['nombre','precio','categoria','stock'] as $c) {
            if (empty($data[$c])) responder(['error' => "El campo '$c' es obligatorio"], 400);
        }

        $resultado = $this->model->crear(
            $data['nombre'],
            floatval($data['precio']),
            $data['categoria'],
            intval($data['stock']),
            $data['img_url']    ?? '',
            $data['descripcion']?? '',
            $data['precio_antes']?? null,
            $data['badge']       ?? null,
            $data['descuento']   ?? null
        );

        responder($resultado, isset($resultado['error']) ? 400 : 201);
    }

    // PUT ?accion=editar&id=5  (solo admin)
    public function editar() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        $id   = intval($_GET['id'] ?? 0);
        $data = json_decode(file_get_contents('php://input'), true);

        $ok = $this->model->editar(
            $id,
            $data['nombre'],
            floatval($data['precio']),
            $data['categoria'],
            intval($data['stock']),
            $data['img_url']    ?? '',
            $data['descripcion']?? ''
        );
        responder($ok ? ['success' => true] : ['error' => 'Error al editar producto']);
    }

    // DELETE ?accion=eliminar&id=5  (solo admin)
    public function eliminar() {
        setJsonHeaders();
        if (!esAdmin()) responder(['error' => 'No autorizado'], 403);
        $id = intval($_GET['id'] ?? 0);
        $ok = $this->model->eliminar($id);
        responder($ok ? ['success' => true] : ['error' => 'Error al eliminar producto']);
    }
}

// ── Router ──────────────────────────────────────────────────
$controller = new ProductoController();
$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'listar':   $controller->listar();   break;
    case 'buscar':   $controller->buscar();   break;
    case 'detalle':  $controller->detalle();  break;
    case 'crear':    $controller->crear();    break;
    case 'editar':   $controller->editar();   break;
    case 'eliminar': $controller->eliminar(); break;
    default: responder(['error' => 'Acción no encontrada'], 404);
}
?>
