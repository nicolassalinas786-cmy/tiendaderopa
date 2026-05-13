<?php
// ============================================================
// config/database.php
// Conexión a la base de datos MySQL — Tienda Salinas
// ============================================================

define('DB_HOST',     '127.0.0.1');
define('DB_PORT',     3320);
define('DB_USER',     'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'salinas_db');
define('DB_CHARSET',  'utf8mb4');

function conectarDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
    $conn->set_charset(DB_CHARSET);

    if ($conn->connect_error) {
        throw new Exception('Error de conexión: ' . $conn->connect_error);
    }
    return $conn;
}
?>
