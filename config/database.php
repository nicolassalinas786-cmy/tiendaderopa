<?php
// ============================================================
// config/database.php — Configuración general — Tienda Salinas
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

// ── Aplicación ────────────────────────────────────────────────
define('BASE_URL',    'https://www.tiendaderopa.byethost16.com');
define('APP_NAME',    'Salinas Original');
define('APP_VERSION', '1.0.0');

// ── Credenciales del administrador ────────────────────────────
define('ADMIN_EMAIL', 'nicolassalinas786@gmail.com');
define('ADMIN_PASS',  'Nicolas123');

// ── Sesión ────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Zona horaria ──────────────────────────────────────────────
date_default_timezone_set('America/Bogota');

// ── Funciones globales ────────────────────────────────────────
function setJsonHeaders() {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
}

function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function responder($data, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
?>
