<?php
// ============================================================
// models/Pedido.php — adaptado a nueva BD
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';

class Pedido {
    private $conn;

    public function __construct() {
        $this->conn = conectarDB();
    }

    public function crear($usuario_id, $items, $total) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO pedidos (id_usuario, total, estado) VALUES (?, ?, 'pendiente')"
            );
            $stmt->bind_param("id", $usuario_id, $total);
            $stmt->execute();
            $pedido_id = $this->conn->insert_id;

            foreach ($items as $item) {
                $det = $this->conn->prepare(
                    "INSERT INTO pedido_detalle (id_pedido, id_producto, nombre_producto, talla, cantidad, precio_unitario)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $det->bind_param("iissid",
                    $pedido_id,
                    $item['producto_id'],
                    $item['nombre'],
                    $item['talla'],
                    $item['cantidad'],
                    $item['precio']
                );
                $det->execute();
            }

            $this->conn->commit();
            return ['success' => true, 'pedido_id' => $pedido_id];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['error' => 'Error al crear pedido: ' . $e->getMessage()];
        }
    }

    public function obtenerPorUsuario($usuario_id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, GROUP_CONCAT(pd.nombre_producto SEPARATOR ', ') AS productos
             FROM pedidos p
             LEFT JOIN pedido_detalle pd ON p.id_pedido = pd.id_pedido
             WHERE p.id_usuario = ?
             GROUP BY p.id_pedido
             ORDER BY p.fecha DESC"
        );
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerTodos() {
        $result = $this->conn->query(
            "SELECT p.*, CONCAT(u.nombre,' ',u.apellido) AS cliente,
             GROUP_CONCAT(pd.nombre_producto SEPARATOR ', ') AS productos
             FROM pedidos p
             JOIN usuarios u ON p.id_usuario = u.id_usuario
             LEFT JOIN pedido_detalle pd ON p.id_pedido = pd.id_pedido
             GROUP BY p.id_pedido
             ORDER BY p.fecha DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function obtenerDetalle($pedido_id) {
        $stmt = $this->conn->prepare(
            "SELECT pd.*, pr.imagen FROM pedido_detalle pd
             LEFT JOIN productos pr ON pd.id_producto = pr.id_producto
             WHERE pd.id_pedido = ?"
        );
        $stmt->bind_param("i", $pedido_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cambiarEstado($pedido_id, $estado) {
        $estados = ['pendiente', 'procesando', 'en camino', 'entregado', 'cancelado'];
        if (!in_array($estado, $estados)) return ['error' => 'Estado inválido'];
        $stmt = $this->conn->prepare("UPDATE pedidos SET estado=? WHERE id_pedido=?");
        $stmt->bind_param("si", $estado, $pedido_id);
        return $stmt->execute()
            ? ['success' => true]
            : ['error' => 'Error al actualizar estado'];
    } 
}
?>
