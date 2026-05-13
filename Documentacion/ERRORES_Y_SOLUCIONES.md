# 🔧 Guía de Errores, Diagnóstico y Soluciones — Salinas Original

> Este documento explica qué hace cada módulo del sistema, qué puede fallar, por qué falla y cómo solucionarlo.

---

## 📋 Índice

1. [Errores de Conexión a Base de Datos](#1-errores-de-conexión-a-base-de-datos)
2. [Login no funciona](#2-login-no-funciona)
3. [Registro de usuarios falla](#3-registro-de-usuarios-falla)
4. [Productos no aparecen en la tienda](#4-productos-no-aparecen-en-la-tienda)
5. [Imágenes en blanco o rotas](#5-imágenes-en-blanco-o-rotas)
6. [Carrito no guarda productos](#6-carrito-no-guarda-productos)
7. [Pago no procesa](#7-pago-no-procesa)
8. [Panel Admin no carga](#8-panel-admin-no-carga)
9. [Reportes no muestran datos](#9-reportes-no-muestran-datos)
10. [Chat IA (Sara) no responde](#10-chat-ia-sara-no-responde)
11. [Historial de compras vacío](#11-historial-de-compras-vacío)
12. [Mis Pedidos no aparece el nuevo pedido](#12-mis-pedidos-no-aparece-el-nuevo-pedido)
13. [Alertas de stock no aparecen](#13-alertas-de-stock-no-aparecen)
14. [Reseñas no se guardan](#14-reseñas-no-se-guardan)
15. [Devoluciones no envía el formulario](#15-devoluciones-no-envía-el-formulario)
16. [Página en blanco al entrar](#16-página-en-blanco-al-entrar)
17. [Sesión se cierra sola](#17-sesión-se-cierra-sola)
18. [Precios se muestran mal](#18-precios-se-muestran-mal)

---

## 1. Errores de Conexión a Base de Datos

### ¿Qué hace este módulo?
`config/database.php` establece la conexión entre PHP y MySQL usando `mysqli`. Si falla, **ninguna función que use la BD funcionará** (login de clientes, registro, pedidos).

### Error típico
```
Fatal error: Uncaught mysqli_sql_exception: No se puede establecer una conexión
```

### ¿Por qué se daña?
| Causa | Explicación |
|---|---|
| MySQL no está corriendo | Laragon no fue iniciado o MySQL se detuvo |
| Puerto incorrecto | Laragon usa el puerto **3320**, no el 3306 estándar |
| Base de datos no existe | No se ejecutó el archivo `sql/salinas_db.sql` |
| Credenciales incorrectas | Se cambió el usuario o contraseña de MySQL |

### Cómo solucionarlo
1. Abrir Laragon → verificar que MySQL diga **"started"**
2. Verificar `config/database.php`:
```php
define('DB_HOST',     '127.0.0.1');
define('DB_PORT',     3320);        // ← Puerto de Laragon
define('DB_USER',     'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'salinas_db');
```
3. Si la BD no existe: abrir HeidiSQL → ejecutar `sql/salinas_db.sql`
4. Probar conexión directa en el navegador:
```
http://localhost:8081/proyecto_nicolas/config/database.php
```
Si no da error, la conexión funciona.

---

## 2. Login no funciona

### ¿Qué hace este módulo?
`public/login.php` recibe el formulario POST con correo y contraseña. Primero verifica si es admin comparando con las constantes en `config/config.php`. Si no, consulta la BD con `models/Usuario.php → login()`.

### Lógica del flujo
```
POST correo + password
    ↓
¿Es admin? (correo === ADMIN_EMAIL && password === ADMIN_PASS)
    ├── SÍ → $_SESSION['rol'] = 'admin' → redirige a admin.php
    └── NO → consulta BD → password_verify() → $_SESSION → redirige a index.php
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `session_start()` no se llama | La sesión no se guarda | Verificar que `config/config.php` tenga `session_start()` al inicio |
| Constantes de admin cambiadas | Admin no puede entrar | Revisar `ADMIN_EMAIL` y `ADMIN_PASS` en `config/config.php` |
| BD sin conexión | Cliente no puede entrar | Ver sección 1 |
| `password_verify()` falla | Contraseña correcta pero no entra | El hash en BD fue generado con otro algoritmo; regenerar con `password_hash()` |
| Redirect no funciona | Se queda en login.php | Verificar que no haya `echo` o espacios antes de `header()` |

### Verificación rápida
```php
// Agregar temporalmente en login.php para depurar:
var_dump($_SESSION);
var_dump($resultado);
```

---

## 3. Registro de usuarios falla

### ¿Qué hace este módulo?
`public/registro.php` valida los 3 pasos del formulario en JavaScript, luego envía POST a PHP que llama a `models/Usuario.php → registrar()`. Inserta en la tabla `usuarios` con `id_rol = 1` (cliente).

### Lógica del flujo
```
Paso 1 (JS valida) → Paso 2 (JS valida) → Paso 3 → POST a registro.php
    ↓
PHP valida campos → verifica correo único → password_hash() → INSERT usuarios
    ↓
Éxito → muestra pantalla de bienvenida → link a login.php
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| BD sin conexión | "No se puede conectar a la base de datos" | Ver sección 1 |
| Tabla `roles` vacía | Error de FK al insertar | Ejecutar: `INSERT INTO roles (nombre) VALUES ('cliente'), ('admin');` |
| Correo ya registrado | "El correo ya está registrado" | Normal — usar otro correo |
| Validación JS desactivada | Formulario llega incompleto a PHP | PHP también valida; revisar los `if (empty(...))` en registro.php |
| `codigo_postal` muy largo | Error de BD | El campo acepta máximo 10 caracteres |

---

## 4. Productos no aparecen en la tienda

### ¿Qué hace este módulo?
`public/js/datos.js` contiene el array `catalogoProductos[]` con los 42 productos. `public/js/productos.js → renderProductos()` genera el HTML del grid. Si el array está vacío o el script no carga, el grid queda en blanco.

### Lógica del flujo
```
index.php carga → datos.js define catalogoProductos[]
    ↓
app.js llama renderProductos(catalogoProductos)
    ↓
productos.js genera HTML → lo inserta en #grid-productos
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `datos.js` no carga | Grid vacío, error en consola: "catalogoProductos is not defined" | Verificar que `<script src="js/datos.js">` esté en index.php antes de los demás scripts |
| Error de sintaxis en datos.js | Todos los scripts dejan de funcionar | Abrir consola del navegador (F12) → ver el error exacto |
| `#grid-productos` no existe en el HTML | `renderProductos` no hace nada | Verificar que el div con `id="grid-productos"` esté en index.php |
| El orden de scripts es incorrecto | "renderProductos is not defined" | El orden correcto es: datos.js → carrito.js → productos.js → registro.js → usuario.js → admin.js → app.js → nav.js → pago.js → resenas.js → historial.js → chatia.js |

### Orden correcto de scripts en index.php
```html
<script src="js/datos.js"></script>
<script src="js/carrito.js"></script>
<script src="js/productos.js"></script>
<script src="js/registro.js"></script>
<script src="js/usuario.js"></script>
<script src="js/admin.js"></script>
<script src="js/app.js"></script>
<script src="js/nav.js"></script>
<script src="js/pago.js"></script>
<script src="js/resenas.js"></script>
<script src="js/historial.js"></script>
<script src="js/chatia.js"></script>
```

---

## 5. Imágenes en blanco o rotas

### ¿Qué hace este módulo?
Cada producto en `datos.js` tiene una propiedad `img` con una URL de Unsplash. Si la URL no carga, el HTML tiene `onerror` que muestra un placeholder con el color de la categoría.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| URL de Unsplash expirada | Imagen en blanco o ícono de placeholder | Reemplazar la URL en `datos.js` por una nueva de Unsplash |
| Sin conexión a internet | Todas las imágenes en blanco | Normal si no hay internet; usar imágenes locales en `/img/` |
| URL mal escrita | Error 404 en la imagen | Revisar la URL en `datos.js` |
| Imágenes locales con ruta incorrecta | Imagen rota | Usar ruta relativa: `img: '../img/nombre.jpg'` |

### Cómo verificar
Abrir F12 → pestaña **Network** → filtrar por **Img** → ver cuáles dan error 404 o 403.

---

## 6. Carrito no guarda productos

### ¿Qué hace este módulo?
`public/js/carrito.js` mantiene el array `carrito[]` en memoria (JavaScript). Al agregar un producto desde el modal de detalle, `agregarDesdeDetalle()` en `productos.js` hace push al array y llama `renderCarrito()`.

### Lógica del flujo
```
Usuario clic "Agregar al carrito"
    ↓
agregarDesdeDetalle() → verifica talla seleccionada
    ↓
push a carrito[] → renderCarrito() → actualiza el panel lateral
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| No se seleccionó talla | Aparece "Selecciona una talla" en rojo | Normal — el usuario debe elegir talla |
| `carrito[]` no está definido | Error: "carrito is not defined" | Verificar que `carrito.js` cargue antes de `productos.js` |
| `#carrito-items` no existe | El panel no se actualiza | Verificar el HTML del panel carrito en index.php |
| Producto con stock = 0 | Botón desactivado | Normal — el producto no tiene stock |

---

## 7. Pago no procesa

### ¿Qué hace este módulo?
`public/js/pago.js` maneja el modal de pago en 3 pasos: elegir método → ingresar datos → confirmar. Al confirmar, simula un procesamiento de 2 segundos, guarda en `localStorage` y abre "Mis Pedidos".

### Lógica del flujo
```
abrirPago()
    ↓
¿Hay sesión? → NO → muestra modal "Inicia sesión"
    ↓ SÍ
Paso 1: elegir Nequi o Bancolombia
    ↓
Paso 2: ingresar datos (teléfono o cuenta)
    ↓
confirmarPago() → valida campos → setTimeout 2s → guarda historial → abre Mis Pedidos
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| Usuario no logueado | Aparece modal "Inicia sesión" | Normal — debe registrarse primero |
| `sessionStorage` vacío | Siempre pide login aunque esté logueado | Verificar que `index.php` inyecte la sesión PHP en sessionStorage al cargar |
| `guardarPedidoEnHistorial` no definida | Error en consola al confirmar | Verificar que `historial.js` cargue antes de `pago.js` |
| `abrirModalPedidos` no definida | Error al finalizar | Verificar que `nav.js` cargue antes de `pago.js` |
| Carrito vacío | `abrirPago()` no hace nada | Normal — agregar productos primero |

---

## 8. Panel Admin no carga

### ¿Qué hace este módulo?
`public/admin.php` verifica `$_SESSION['rol'] === 'admin'` al inicio. Si no es admin, redirige a `login.php`. Luego carga `datos.js` y `admin.js` para renderizar las tablas.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| Sesión no tiene rol 'admin' | Redirige a login.php | Iniciar sesión con las credenciales de admin |
| `session_start()` no se llama | `$_SESSION` vacío | Verificar que `config/config.php` tenga `session_start()` |
| `datos.js` con error de sintaxis | Tablas vacías | Abrir F12 → consola → ver el error |
| `admin.js` no carga | Funciones no definidas | Verificar la ruta `js/admin.js` en admin.php |
| `#panel-dashboard` no existe | `cambiarPanel()` falla | Verificar el HTML de admin.php |

### Verificación rápida
```
Abrir: http://localhost:8081/proyecto_nicolas/public/admin.php
Si redirige → no hay sesión de admin
Si carga en blanco → error en JS (ver F12)
```

---

## 9. Reportes no muestran datos

### ¿Qué hace este módulo?
`admin.js → renderReporte(periodo)` lee el objeto `reporteData[periodo]` con datos estáticos demo y genera las gráficas de barras, distribución por categoría, top productos y tabla de pedidos.

### Lógica del flujo
```
cambiarPanel('reportes') → renderReporte('semana')
    ↓
Lee reporteData['semana'] → actualiza KPIs → genera barras → llena tablas
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `reporteData` no definido | Error: "reporteData is not defined" | Verificar que el código de reportes esté al final de `admin.js` |
| `#panel-reportes` no existe en HTML | `cambiarPanel('reportes')` no hace nada | Verificar que el div `id="panel-reportes"` esté en `admin.php` |
| `periodoActual` no inicializado | Botones de filtro no funcionan | Verificar `let periodoActual = 'semana';` en `admin.js` |
| `filtrarReporte()` no existe | Botones no responden | Verificar que la función esté definida en `admin.js` |
| `exportarReporte()` falla | No descarga CSV | Verificar que el navegador permita descargas automáticas |

---

## 10. Chat IA (Sara) no responde

### ¿Qué hace este módulo?
`public/js/chatia.js` mantiene una base de conocimiento con 19 temas. `buscarRespuesta()` normaliza el texto del usuario (minúsculas, sin tildes) y busca coincidencias en los `tags[]` de cada tema. Si no encuentra, devuelve respuesta por defecto.

### Lógica del flujo
```
Usuario escribe mensaje → enviarMensajeChat()
    ↓
agregarMensaje(texto, 'usuario') → mostrarEscribiendo()
    ↓
setTimeout(400-900ms) → buscarRespuesta(texto)
    ├── respuestaContextual() → revisa carrito, historial, sesión
    └── base de conocimiento → busca por tags
    ↓
agregarMensaje(respuesta, 'bot')
```

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| Panel abierto al cargar | Chat se abre solo | Verificar que `chat-panel` tenga `style="display:none !important"` en el HTML |
| `chatia.js` no carga | Botón no responde | Verificar `<script src="js/chatia.js">` en index.php |
| `abrirChat()` no definida | Error al hacer clic | Verificar que `chatia.js` cargue correctamente |
| `carrito` no definido en contexto | Error al preguntar por carrito | Verificar que `carrito.js` cargue antes de `chatia.js` |
| `localStorage` bloqueado | Historial no disponible para Sara | Ocurre en modo incógnito; normal |

---

## 11. Historial de compras vacío

### ¿Qué hace este módulo?
`public/js/historial.js` guarda cada pedido confirmado en `localStorage` con la clave `salinas_historial`. Al abrir el modal, lee ese array y lo renderiza.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `localStorage` limpiado | Historial vacío | Normal si se borró el caché del navegador |
| `guardarPedidoEnHistorial()` no se llama | Pedido no aparece | Verificar en `pago.js` que se llame después de confirmar |
| `historial.js` no carga | Modal no abre | Verificar el `<script>` en index.php |
| Modo incógnito | localStorage no persiste | Usar navegador normal |
| `#modal-historial` no existe | Modal no aparece | Verificar el HTML en index.php |

---

## 12. Mis Pedidos no aparece el nuevo pedido

### ¿Qué hace este módulo?
`nav.js → abrirModalPedidos()` combina los pedidos del `localStorage` (compras reales) con `pedidosData[]` (datos demo). Los pedidos locales aparecen primero con borde café y etiqueta "Nuevo".

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `pago.js` no llama `guardarPedidoEnHistorial` | Pedido no se guarda | Verificar el bloque `setTimeout` en `confirmarPago()` |
| `finalizarYCerrar()` no llama `abrirModalPedidos` | Modal no se abre al terminar | Verificar la función en `pago.js` |
| `historial.js` carga después de `nav.js` | `guardarPedidoEnHistorial` no definida | Verificar orden de scripts |
| `usuarioActual` es null | Nombre del cliente no aparece | Normal si no hay sesión activa |

---

## 13. Alertas de stock no aparecen

### ¿Qué hace este módulo?
`admin.js → mostrarAlertasStock()` filtra `catalogoProductos[]` buscando productos con `stock === 0` (sin stock) o `stock <= 5` (stock bajo). Genera HTML en `#alertas-stock` del dashboard.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `#alertas-stock` no existe en HTML | Alertas no aparecen | Verificar el div en `admin.php` dentro de `panel-dashboard` |
| `mostrarAlertasStock()` no se llama | Alertas nunca aparecen | Verificar que se llame en el bloque `<script>` al final de `admin.php` |
| Todos los productos tienen stock > 5 | No hay alertas | Normal — no hay productos con stock bajo |
| `catalogoProductos` vacío | Sin alertas | Verificar que `datos.js` cargue antes de `admin.js` |

---

## 14. Reseñas no se guardan

### ¿Qué hace este módulo?
`public/js/resenas.js` mantiene `resenasDB{}` en memoria (se pierde al recargar). `enviarResena()` valida estrellas, nombre y comentario, luego hace `unshift` al array del producto y re-renderiza.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| `estrellasSeleccionadas === 0` | "Selecciona una calificación" | Normal — el usuario debe hacer clic en las estrellas |
| Comentario menor a 10 caracteres | Error de validación | Normal — escribir más texto |
| `resenas.js` no carga | Sección de reseñas no aparece | Verificar `<script src="js/resenas.js">` en index.php |
| `#resenas-contenedor` no existe | `renderResenas()` no hace nada | Verificar el div en el modal de detalle en index.php |
| Recarga de página | Reseñas desaparecen | Normal — están en memoria, no en BD |

---

## 15. Devoluciones no envía el formulario

### ¿Qué hace este módulo?
`public/devoluciones.php` valida el formulario en JavaScript con `enviarSolicitud()`. Verifica pedido, nombre, correo, producto, tipo y motivo. Simula el envío con `setTimeout` y muestra confirmación.

### ¿Por qué se daña?
| Causa | Síntoma | Solución |
|---|---|---|
| Campo vacío | Mensaje de error en rojo | Normal — completar todos los campos |
| Motivo menor a 10 caracteres | Error de validación | Escribir descripción más detallada |
| `dev-tipo` sin seleccionar | "Selecciona el tipo" | Elegir una opción del dropdown |
| Cambio de talla sin seleccionar talla | "Selecciona la talla deseada" | Hacer clic en una talla |
| JavaScript desactivado | Formulario no valida | Activar JavaScript en el navegador |

---

## 16. Página en blanco al entrar

### ¿Por qué ocurre?
| Causa | Solución |
|---|---|
| Error de PHP (sintaxis) | Abrir F12 → Network → ver respuesta del servidor; o revisar logs de Laragon |
| `session_start()` llamado dos veces | Buscar doble `require_once 'config/config.php'` |
| `header()` después de output | Verificar que no haya `echo` o HTML antes de `header()` en login.php |
| Apache no está corriendo | Abrir Laragon → Start All |
| Puerto incorrecto en la URL | Verificar el puerto de Apache en Laragon |

### Cómo ver el error exacto
1. Abrir Laragon → **Logs** → `apache/error.log`
2. O agregar al inicio de cualquier PHP:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

---

## 17. Sesión se cierra sola

### ¿Por qué ocurre?
| Causa | Solución |
|---|---|
| `session_start()` no está en `config.php` | Verificar que esté al inicio del archivo |
| PHP destruye la sesión por inactividad | Aumentar `session.gc_maxlifetime` en php.ini |
| `logout.php` se llama accidentalmente | Verificar que ningún link apunte a logout.php sin querer |
| `sessionStorage` se limpia | Ocurre al cerrar la pestaña; es comportamiento normal de sessionStorage |
| Dos pestañas con sesiones distintas | sessionStorage es por pestaña; usar localStorage si se necesita persistencia |

---

## 18. Precios se muestran mal

### ¿Por qué ocurre?
Los precios están en **pesos colombianos (COP)** como números enteros (ej: `89900`). La función `formatCOP()` en `productos.js` y `cop()` en `carrito.js` los formatea con `toLocaleString('es-CO')`.

| Causa | Síntoma | Solución |
|---|---|---|
| `formatCOP` no definida | Precio aparece como número crudo `89900` | Verificar que `productos.js` tenga la función `formatCOP()` al inicio |
| `cop()` no definida en carrito | Precio sin formato en el carrito | Verificar que `carrito.js` tenga la función `cop()` |
| Precio en datos.js con decimales | Se muestra `89900.00` | Los precios deben ser enteros: `89900` no `89900.00` |
| `toLocaleString` no soportado | Número sin puntos de miles | Ocurre en navegadores muy antiguos; usar Chrome o Firefox |

---

## 🛠️ Herramientas de Diagnóstico Rápido

### Consola del navegador (F12)
```javascript
// Ver productos cargados
console.log(catalogoProductos.length);

// Ver sesión actual
console.log(sessionStorage.getItem('salinas_usuario'));

// Ver historial de compras
console.log(JSON.parse(localStorage.getItem('salinas_historial')));

// Ver carrito actual
console.log(carrito);

// Ver favoritos
console.log([...favoritosSet]);
```

### Verificar sesión PHP
Crear archivo temporal `public/debug_sesion.php`:
```php
<?php
require_once '../config/config.php';
echo '<pre>';
print_r($_SESSION);
echo '</pre>';
```
Acceder: `http://localhost:8081/proyecto_nicolas/public/debug_sesion.php`

### Verificar conexión BD
Crear archivo temporal `public/debug_bd.php`:
```php
<?php
require_once '../config/database.php';
try {
    $conn = conectarDB();
    echo '✅ Conexión exitosa a ' . DB_NAME;
} catch (Exception $e) {
    echo '❌ Error: ' . $e->getMessage();
}
```

---

## 📌 Reglas de Oro para No Romper el Sistema

1. **No cambiar el orden de los scripts** en `index.php` — cada uno depende del anterior
2. **No eliminar IDs del HTML** — los scripts buscan elementos por ID exacto
3. **No cambiar nombres de funciones** — están referenciadas en el HTML con `onclick`
4. **`session_start()` siempre primero** — debe ser la primera línea ejecutable en PHP
5. **Los precios son enteros COP** — no usar decimales en `datos.js`
6. **`config/config.php` siempre con `require_once`** — nunca `require` (evita doble inclusión)

---

*Documentación técnica de errores — Proyecto Salinas Original — 2025*
