<?php
// ============================================================
// models/Usuario.php — adaptado a nueva BD
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';

class Usuario {
    private $conn;

    public function __construct() {
        $this->conn = conectarDB();
    }

    // Registrar nuevo usuario (id_rol 1 = cliente)
    public function registrar($nombre, $apellido, $correo, $telefono, $ciudad, $cp, $direccion, $password) {
        $check = $this->conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $check->bind_param("s", $correo);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            return ['error' => 'El correo ya está registrado'];
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare(
            "INSERT INTO usuarios (nombre, apellido, correo, telefono, ciudad, codigo_postal, direccion, password, id_rol)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)"
        );
        $stmt->bind_param("ssssssss", $nombre, $apellido, $correo, $telefono, $ciudad, $cp, $direccion, $hash);

        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        }
        return ['error' => 'Error al registrar usuario'];
    }

    // Iniciar sesión
    public function login($correo, $password) {
        $stmt = $this->conn->prepare(
            "SELECT u.*, r.nombre AS rol_nombre
             FROM usuarios u
             JOIN roles r ON u.id_rol = r.id_rol
             WHERE u.correo = ?"
        );
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            return ['error' => 'Correo o contraseña incorrectos'];
        }

        return ['success' => true, 'usuario' => $usuario];
    }

    // Obtener todos los usuarios (admin)
    public function obtenerTodos() {
        $result = $this->conn->query(
            "SELECT u.id_usuario, u.nombre, u.apellido, u.correo, u.telefono,
                    u.ciudad, u.fecha_registro, r.nombre AS rol
             FROM usuarios u
             JOIN roles r ON u.id_rol = r.id_rol
             ORDER BY u.fecha_registro DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Obtener usuario por ID
    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare(
            "SELECT u.*, r.nombre AS rol_nombre
             FROM usuarios u
             JOIN roles r ON u.id_rol = r.id_rol
             WHERE u.id_usuario = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Actualizar perfil
    public function actualizar($id, $nombre, $apellido, $telefono, $ciudad, $direccion) {
        $stmt = $this->conn->prepare(
            "UPDATE usuarios SET nombre=?, apellido=?, telefono=?, ciudad=?, direccion=? WHERE id_usuario=?"
        );
        $stmt->bind_param("sssssi", $nombre, $apellido, $telefono, $ciudad, $direccion, $id);
        return $stmt->execute();
    }

    // Eliminar usuario
    public function eliminar($id) {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
