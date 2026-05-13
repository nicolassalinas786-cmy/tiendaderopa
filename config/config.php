<?php
// ============================================================
// config/config.php
// Configuración general — Tienda Salinas
// ============================================================

// URL base del proyecto
define('BASE_URL', 'http://localhost/salinas');

// Nombre del sistema
define('APP_NAME',    'Salinas Original');
define('APP_VERSION', '1.0.0');

// Credenciales del administrador (demo)
define('ADMIN_EMAIL', 'nicolassalinas786@gmail.com');
define('ADMIN_PASS',  'Nicolas123');

// Configuración de sesión
session_start();

// Zona horaria
date_default_timezone_set('America/Bogota');

// Cabeceras para API JSON
function setJsonHeaders() {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
    header('Access-Control-Allow-Headers: Content-Type');
}

// Verificar si hay sesión activa
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

// Verificar si es administrador
function esAdmin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

// Respuesta JSON estándar
function responder($data, $codigo = 200) {
    http_response_code($codigo);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
?>
