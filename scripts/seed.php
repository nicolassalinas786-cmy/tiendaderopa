<?php
// ============================================================
// scrits/seed.php
// Script para poblar la base de datos con datos de prueba
// Ejecutar UNA sola vez: php scrits/seed.php
// ============================================================
require_once dirname(__DIR__) . '/config/database.php';

echo "🌱 Iniciando seed de la base de datos Salinas...\n\n";

$conn = conectarDB();

// ── 1. Crear tablas ─────────────────────────────────────────
$sql = file_get_contents(__DIR__ . '/../sql/salinas_db.sql');
$queries = array_filter(array_map('trim', explode(';', $sql)));

$errores = 0;
foreach ($queries as $query) {
    if (!empty($query) && !$conn->query($query)) {
        echo "⚠️  Error: " . $conn->error . "\n";
        $errores++;
    }
}

if ($errores === 0) {
    echo "✅ Tablas creadas correctamente\n";
} else {
    echo "⚠️  Se encontraron $errores errores al crear tablas\n";
}

// ── 2. Verificar datos ───────────────────────────────────────
$usuarios  = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$productos = $conn->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$pedidos   = $conn->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];

echo "\n📊 Datos insertados:\n";
echo "   👤 Usuarios:  $usuarios\n";
echo "   👕 Productos: $productos\n";
echo "   📦 Pedidos:   $pedidos\n";

echo "\n✅ Seed completado. ¡La base de datos está lista!\n";
echo "\n🔑 Acceso admin: admin@salinas.com / admin123\n";
$conn->close();
?>
