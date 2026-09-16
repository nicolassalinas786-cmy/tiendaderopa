<?php
// ============================================================
// models/Producto.php — adaptado a nueva BD
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';

class Producto {
    private $conn;

    public function __construct() {
        $this->conn = conectarDB();
    }

    public function obtenerTodos() {
        $result = $this->conn->query("SELECT * FROM productos ORDER BY fecha_creacion DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorCategoria($categoria) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE categoria = ?");
        $stmt->bind_param("s", $categoria);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id_producto = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function buscar($query) {
        $q = '%' . $query . '%';
        $stmt = $this->conn->prepare(
            "SELECT * FROM productos WHERE nombre LIKE ? OR categoria LIKE ? OR descripcion LIKE ?"
        );
        $stmt->bind_param("sss", $q, $q, $q);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function crear($nombre, $precio, $categoria, $stock, $imagen, $descripcion, $precio_antes = null, $descuento = null) {
        $stmt = $this->conn->prepare(
            "INSERT INTO productos (nombre, precio, categoria, stock_actual, imagen, descripcion, precio_antes, descuento)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sdsissss", $nombre, $precio, $categoria, $stock, $imagen, $descripcion, $precio_antes, $descuento);
        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        }
        return ['error' => 'Error al crear producto'];
    }

    public function editar($id, $nombre, $precio, $categoria, $stock, $imagen, $descripcion) {
        $stmt = $this->conn->prepare(
            "UPDATE productos SET nombre=?, precio=?, categoria=?, stock_actual=?, imagen=?, descripcion=? WHERE id_producto=?"
        );
        $stmt->bind_param("sdsissi", $nombre, $precio, $categoria, $stock, $imagen, $descripcion, $id);
        return $stmt->execute();
    }

    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id_producto = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function reducirStock($id, $cantidad) {
        $stmt = $this->conn->prepare(
            "UPDATE productos SET stock_actual = stock_actual - ? WHERE id_producto = ? AND stock_actual >= ?"
        );
        $stmt->bind_param("iii", $cantidad, $id, $cantidad);
        return $stmt->execute();
    }
}
?>
