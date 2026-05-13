<?php
// ============================================================
// scripts/descargar_imagenes.php
// Descarga todas las imágenes de productos a la carpeta /img
// Ejecutar desde: http://localhost:8081/proyecto_nicolas/scripts/descargar_imagenes.php
// ============================================================

set_time_limit(300);
$imgDir = __DIR__ . '/../img/';

$productos = [
    // BUZOS
    ['nombre' => 'buzo-oversized-negro',   'url' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=500&q=80'],
    ['nombre' => 'hoodie-gris-jaspeado',   'url' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=500&q=80'],
    ['nombre' => 'buzo-zip-cafe',          'url' => 'https://images.unsplash.com/photo-1509942774463-acf339cf87d5?w=500&q=80'],
    ['nombre' => 'hoodie-blanco-basico',   'url' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&q=80'],
    ['nombre' => 'buzo-tie-dye-azul',      'url' => 'https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?w=500&q=80'],
    ['nombre' => 'hoodie-verde-oliva',     'url' => 'https://images.unsplash.com/photo-1564557287817-3785e38ec1f5?w=500&q=80'],
    // CAMISAS
    ['nombre' => 'camisa-oxford-blanca',   'url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&q=80'],
    ['nombre' => 'camisa-rayas-azul',      'url' => 'https://images.unsplash.com/photo-1620012253295-c15cc3e65df4?w=500&q=80'],
    ['nombre' => 'camisa-slim-negra',      'url' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=500&q=80'],
    ['nombre' => 'camisa-lino-beige',      'url' => 'https://images.unsplash.com/photo-1607345366928-199ea26cfe3e?w=500&q=80'],
    ['nombre' => 'camisa-cuadros-roja',    'url' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=500&q=80'],
    ['nombre' => 'camisa-denim-azul',      'url' => 'https://images.unsplash.com/photo-1563630423918-b58f07336ac5?w=500&q=80'],
    // CHAQUETAS
    ['nombre' => 'chaqueta-cuero-negro',   'url' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500&q=80'],
    ['nombre' => 'blazer-azul-marino',     'url' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=500&q=80'],
    ['nombre' => 'chaqueta-bomber-kaki',   'url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80'],
    ['nombre' => 'chaqueta-denim-azul',    'url' => 'https://images.unsplash.com/photo-1548126032-079a0fb0099d?w=500&q=80'],
    ['nombre' => 'blazer-gris-slim',       'url' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=500&q=80'],
    ['nombre' => 'chaqueta-puffer-negra',  'url' => 'https://images.unsplash.com/photo-1608063615781-e2ef8c73d114?w=500&q=80'],
    // PANTALONES
    ['nombre' => 'jean-slim-azul',         'url' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=500&q=80'],
    ['nombre' => 'pantalon-chino-beige',   'url' => 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500&q=80'],
    ['nombre' => 'pantalon-formal-negro',  'url' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&q=80'],
    ['nombre' => 'jean-skinny-oscuro',     'url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&q=80'],
    ['nombre' => 'pantalon-cargo-verde',   'url' => 'https://images.unsplash.com/photo-1517445312882-bc9910d016b7?w=500&q=80'],
    ['nombre' => 'jean-wide-leg-azul',     'url' => 'https://images.unsplash.com/photo-1604176354204-9268737828e4?w=500&q=80'],
    // ACCESORIOS
    ['nombre' => 'mochila-urban-negro',    'url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80'],
    ['nombre' => 'reloj-clasico-dorado',   'url' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=500&q=80'],
    ['nombre' => 'cinturon-cuero-marron',  'url' => 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?w=500&q=80'],
    ['nombre' => 'gorra-negra-basica',     'url' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=500&q=80'],
    ['nombre' => 'bufanda-gris-lana',      'url' => 'https://images.unsplash.com/photo-1520903920243-00d872a2d1c9?w=500&q=80'],
    ['nombre' => 'gafas-sol-cafe',         'url' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=500&q=80'],
    ['nombre' => 'bolso-cuero-camel',      'url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80'],
    // NUEVOS
    ['nombre' => 'camisa-lino-blanco',     'url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=500&q=80'],
    ['nombre' => 'buzo-premium-blanco',    'url' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500&q=80'],
    ['nombre' => 'pantalon-jogger-gris',   'url' => 'https://images.unsplash.com/photo-1552902865-b72c031ac5ea?w=500&q=80'],
    ['nombre' => 'polo-pique-blanco',      'url' => 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=500&q=80'],
    ['nombre' => 'chaqueta-corduroy-cafe', 'url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80'],
    // PROMOCIONES
    ['nombre' => 'hoodie-classic-promo',   'url' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=500&q=80'],
    ['nombre' => 'camisa-cuadros-promo',   'url' => 'https://images.unsplash.com/photo-1589310243389-96a5483213a8?w=500&q=80'],
    ['nombre' => 'jean-clasico-promo',     'url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=500&q=80'],
    ['nombre' => 'chaqueta-bomber-promo',  'url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=500&q=80'],
    ['nombre' => 'pantalon-chino-promo',   'url' => 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500&q=80'],
    ['nombre' => 'reloj-plateado-promo',   'url' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=500&q=80'],
];

$ok    = 0;
$error = 0;
$omit  = 0;
$log   = [];

foreach ($productos as $p) {
    $destino = $imgDir . $p['nombre'] . '.jpg';

    // Si ya existe, omitir
    if (file_exists($destino)) {
        $log[] = ['estado' => 'omitido', 'nombre' => $p['nombre']];
        $omit++;
        continue;
    }

    // Descargar con contexto HTTP
    $ctx = stream_context_create([
        'http' => [
            'timeout'     => 15,
            'user_agent'  => 'Mozilla/5.0 (compatible; SalinasBot/1.0)',
            'follow_location' => true,
        ]
    ]);

    $data = @file_get_contents($p['url'], false, $ctx);

    if ($data !== false && strlen($data) > 1000) {
        file_put_contents($destino, $data);
        $log[] = ['estado' => 'ok', 'nombre' => $p['nombre'], 'bytes' => strlen($data)];
        $ok++;
    } else {
        $log[] = ['estado' => 'error', 'nombre' => $p['nombre']];
        $error++;
    }

    usleep(200000); // 200ms entre descargas
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Descarga de imágenes — Salinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8 font-sans">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow p-6 mb-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-1">📦 Descarga de imágenes</h1>
            <p class="text-gray-400 text-sm mb-5">Carpeta destino: <code class="bg-gray-100 px-2 py-0.5 rounded">/img/</code></p>

            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-green-600"><?= $ok ?></p>
                    <p class="text-xs text-green-700 font-medium mt-1">Descargadas</p>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-amber-600"><?= $omit ?></p>
                    <p class="text-xs text-amber-700 font-medium mt-1">Ya existían</p>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
                    <p class="text-3xl font-black text-red-600"><?= $error ?></p>
                    <p class="text-xs text-red-700 font-medium mt-1">Con error</p>
                </div>
            </div>

            <div class="space-y-2 max-h-96 overflow-y-auto">
                <?php foreach ($log as $l): ?>
                <?php
                    $color = match($l['estado']) {
                        'ok'      => 'bg-green-50 text-green-700 border-green-200',
                        'omitido' => 'bg-gray-50 text-gray-500 border-gray-200',
                        'error'   => 'bg-red-50 text-red-600 border-red-200',
                        default   => ''
                    };
                    $icon = match($l['estado']) {
                        'ok'      => '✅',
                        'omitido' => '⏭️',
                        'error'   => '❌',
                        default   => ''
                    };
                ?>
                <div class="flex items-center justify-between border rounded-lg px-3 py-2 text-sm <?= $color ?>">
                    <span><?= $icon ?> <?= htmlspecialchars($l['nombre']) ?>.jpg</span>
                    <?php if ($l['estado'] === 'ok'): ?>
                    <span class="text-xs opacity-60"><?= round($l['bytes']/1024, 1) ?> KB</span>
                    <?php else: ?>
                    <span class="text-xs opacity-60"><?= $l['estado'] ?></span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($ok > 0): ?>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-700">
            <strong>Siguiente paso:</strong> Actualiza las rutas en <code>datos.js</code> para usar las imágenes locales
            en lugar de las URLs de Unsplash. Ejemplo:<br>
            <code class="block mt-2 bg-blue-100 px-3 py-1 rounded">img: '../img/buzo-oversized-negro.jpg'</code>
        </div>
        <?php endif; ?>

        <div class="mt-4 text-center">
            <a href="../public/index.php" class="text-sm text-blue-600 hover:underline">← Volver a la tienda</a>
        </div>
    </div>
</body>
</html>
