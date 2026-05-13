# 📦 Salinas Original — Documentación del Proyecto

> Tienda de ropa en línea desarrollada con PHP, MySQL y JavaScript vanilla.

---

## 📋 Tabla de Contenidos

1. [Descripción General](#descripción-general)
2. [Tecnologías Utilizadas](#tecnologías-utilizadas)
3. [Estructura del Proyecto](#estructura-del-proyecto)
4. [Base de Datos](#base-de-datos)
5. [Configuración e Instalación](#configuración-e-instalación)
6. [Páginas del Sistema](#páginas-del-sistema)
7. [Módulos JavaScript](#módulos-javascript)
8. [Modelos PHP](#modelos-php)
9. [Controladores PHP](#controladores-php)
10. [Funcionalidades](#funcionalidades)
11. [Credenciales de Acceso](#credenciales-de-acceso)
12. [Flujo de Usuario](#flujo-de-usuario)

---

## Descripción General

**Salinas Original** es una tienda de ropa en línea que permite a los clientes explorar un catálogo de productos, agregar artículos al carrito, realizar pagos y hacer seguimiento de sus pedidos. Cuenta con un panel de administración completo para gestionar productos, pedidos y usuarios.

### Características principales

- Catálogo de productos con 42 artículos en 7 categorías
- Sistema de carrito de compras
- Pagos simulados con Nequi y Bancolombia
- Panel de administración con reportes de ventas
- Asistente virtual de IA (Sara)
- Sistema de reseñas y calificaciones
- Historial de compras persistente
- Notificaciones de stock bajo
- Página de devoluciones con formulario
- Precios en pesos colombianos (COP)

---

## Tecnologías Utilizadas

| Tecnología | Versión | Uso |
|---|---|---|
| PHP | 8.1+ | Backend, lógica del servidor |
| MySQL | 8.0 | Base de datos |
| JavaScript | ES6+ | Lógica del frontend |
| Tailwind CSS | CDN | Estilos y diseño |
| Font Awesome | 6.0 | Iconografía |
| Google Fonts | — | Tipografías (Playfair Display, DM Sans) |
| Laragon | 6.0 | Entorno de desarrollo local |

---

## Estructura del Proyecto

```
proyecto_nicolas/
│
├── config/
│   ├── config.php          # Configuración general, sesiones, helpers
│   └── database.php        # Conexión a MySQL
│
├── controllers/
│   ├── UsuarioController.php   # API REST de usuarios
│   ├── ProductoController.php  # API REST de productos
│   └── PedidoController.php    # API REST de pedidos
│
├── models/
│   ├── Usuario.php         # Modelo de usuario (CRUD)
│   ├── Producto.php        # Modelo de producto (CRUD)
│   └── Pedido.php          # Modelo de pedido (CRUD)
│
├── public/
│   ├── index.php           # Tienda principal (clientes)
│   ├── login.php           # Inicio de sesión
│   ├── registro.php        # Registro de nuevos usuarios
│   ├── admin.php           # Panel de administración
│   ├── logout.php          # Cierre de sesión
│   ├── devoluciones.php    # Política y formulario de devoluciones
│   │
│   ├── css/
│   │   └── salinas.css     # Estilos personalizados
│   │
│   └── js/
│       ├── datos.js        # Catálogo de productos y datos globales
│       ├── app.js          # Inicialización y navegación entre vistas
│       ├── nav.js          # Navegación del navbar (catálogo, favoritos, pedidos)
│       ├── carrito.js      # Lógica del carrito de compras
│       ├── productos.js    # Render de productos, filtros, buscador, modal detalle
│       ├── pago.js         # Modal de pago (Nequi / Bancolombia)
│       ├── historial.js    # Historial de compras (localStorage)
│       ├── resenas.js      # Sistema de reseñas y calificaciones
│       ├── chatia.js       # Asistente virtual Sara (IA)
│       ├── admin.js        # Panel admin: tablas, reportes, alertas
│       ├── registro.js     # Formulario de registro en pasos
│       ├── usuario.js      # Sesión, login y navbar de usuario
│       └── salinas.js      # Helpers de API y utilidades
│
├── sql/
│   └── salinas_db.sql      # Script completo de la base de datos
│
├── scripts/
│   └── seed.php            # Script para poblar datos de prueba
│
├── views/
│   └── tienda.html         # Vista de referencia (no funcional)
│
└── Documentacion/
    └── README.md           # Este archivo
```

---

## Base de Datos

### Nombre: `salinas_db`

### Tablas

#### `roles`
| Campo | Tipo | Descripción |
|---|---|---|
| id_rol | INT PK AUTO | Identificador del rol |
| nombre | VARCHAR(50) | Nombre del rol (`cliente`, `admin`) |

#### `usuarios`
| Campo | Tipo | Descripción |
|---|---|---|
| id_usuario | INT PK AUTO | Identificador único |
| nombre | VARCHAR(80) | Nombre del usuario |
| apellido | VARCHAR(80) | Apellido |
| correo | VARCHAR(150) | Correo electrónico (único) |
| telefono | VARCHAR(20) | Teléfono de contacto |
| ciudad | VARCHAR(100) | Ciudad de residencia |
| codigo_postal | VARCHAR(10) | Código postal |
| direccion | VARCHAR(255) | Dirección de envío |
| password | VARCHAR(255) | Contraseña hasheada (bcrypt) |
| id_rol | INT FK | Referencia a `roles` |
| fecha_registro | DATETIME | Fecha de creación |

#### `productos`
| Campo | Tipo | Descripción |
|---|---|---|
| id_producto | INT PK AUTO | Identificador único |
| nombre | VARCHAR(150) | Nombre del producto |
| precio | DECIMAL(10,2) | Precio en COP |
| precio_antes | DECIMAL(10,2) | Precio anterior (para descuentos) |
| categoria | VARCHAR(50) | Categoría del producto |
| stock_actual | INT | Unidades disponibles |
| stock_minimo | INT | Umbral de alerta de stock bajo |
| imagen | VARCHAR(500) | URL de la imagen |
| descripcion | TEXT | Descripción del producto |
| descuento | VARCHAR(10) | Porcentaje de descuento (ej: `-30%`) |
| fecha_creacion | DATETIME | Fecha de registro |

#### `pedidos`
| Campo | Tipo | Descripción |
|---|---|---|
| id_pedido | INT PK AUTO | Identificador único |
| id_usuario | INT FK | Referencia a `usuarios` |
| total | DECIMAL(10,2) | Total del pedido en COP |
| estado | VARCHAR(50) | Estado: `pendiente`, `procesando`, `en camino`, `entregado`, `cancelado` |
| fecha | DATETIME | Fecha del pedido |

#### `pedido_detalle`
| Campo | Tipo | Descripción |
|---|---|---|
| id_detalle | INT PK AUTO | Identificador único |
| id_pedido | INT FK | Referencia a `pedidos` |
| id_producto | INT FK | Referencia a `productos` |
| nombre_producto | VARCHAR(150) | Nombre al momento de la compra |
| talla | VARCHAR(5) | Talla seleccionada |
| cantidad | INT | Cantidad comprada |
| precio_unitario | DECIMAL(10,2) | Precio al momento de la compra |

#### `favoritos`
| Campo | Tipo | Descripción |
|---|---|---|
| id_favorito | INT PK AUTO | Identificador único |
| id_usuario | INT FK | Referencia a `usuarios` |
| id_producto | INT FK | Referencia a `productos` |
| fecha | DATETIME | Fecha en que se marcó como favorito |

---

## Configuración e Instalación

### Requisitos previos

- [Laragon](https://laragon.org/) con Apache y MySQL activos
- PHP 8.1 o superior
- Navegador moderno (Chrome, Firefox, Edge)

### Pasos de instalación

**1. Clonar o copiar el proyecto**
```
Copiar la carpeta proyecto_nicolas en:
C:\laragon\www\proyecto_nicolas
```

**2. Crear la base de datos**
```
Abrir Laragon → Base de Datos (HeidiSQL)
Ejecutar el archivo: sql/salinas_db.sql
```

**3. Verificar configuración de conexión**

Editar `config/database.php`:
```php
define('DB_HOST',     '127.0.0.1');
define('DB_PORT',     3320);        // Puerto de MySQL en Laragon
define('DB_USER',     'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'salinas_db');
```

**4. Acceder al proyecto**
```
http://localhost:8081/proyecto_nicolas/public/login.php
```
> El puerto puede variar. Verificar en Laragon el puerto de Apache.

---

## Páginas del Sistema

### `public/login.php`
Página de inicio de sesión. Procesa el formulario POST, valida credenciales contra la BD o contra las constantes de admin, guarda la sesión PHP y redirige según el rol.

- **Admin** → redirige a `admin.php`
- **Cliente** → redirige a `index.php`

### `public/registro.php`
Formulario de registro en 3 pasos:
1. Datos personales (nombre, apellido, correo, teléfono)
2. Contraseña con indicador de fortaleza
3. Dirección de envío

Al completarse exitosamente redirige a `login.php`.

### `public/index.php`
Tienda principal para clientes. Contiene:
- Navbar con navegación, carrito y perfil de usuario
- Hero con buscador
- Filtros por categoría
- Grid de productos
- Modal de detalle de producto con tallas, cantidad y reseñas
- Panel lateral del carrito
- Modal de pago (Nequi / Bancolombia)
- Modal de historial de compras
- Modal de "Mis Pedidos"
- Asistente virtual Sara
- Sección de catálogo completo por categoría
- Sección de favoritos

### `public/admin.php`
Panel de administración. Requiere sesión de admin. Contiene:
- **Dashboard**: KPIs, gráfica de ventas, más vendidos, pedidos recientes, alertas de stock
- **Productos**: tabla con búsqueda, modal para crear/editar/eliminar
- **Pedidos**: tabla completa con cambio de estado
- **Usuarios**: tabla de clientes registrados
- **Reportes**: gráficas por período, distribución por categoría, top productos, exportar CSV

### `public/devoluciones.php`
Página pública de política de devoluciones con:
- Condiciones y pasos del proceso
- 4 tipos de solicitud (cambio de talla, producto, reembolso, crédito)
- Formulario de solicitud con validación
- Prellenado automático si viene desde el historial

### `public/logout.php`
Destruye la sesión PHP y redirige a `index.php`.

---

## Módulos JavaScript

### `datos.js`
Variables globales del sistema:
- `catalogoProductos[]` — 42 productos con nombre, precio COP, categoría, stock, imagen y descripción
- `usuariosRegistrados[]` — usuarios demo
- `pedidosData[]` — pedidos demo
- Constantes de iconos y colores por categoría

### `app.js`
- Función `mostrarVista(id)` — alterna entre vistas (tienda, admin, login)
- Inicialización de la app: detecta sesión en `sessionStorage` y muestra la vista correcta
- Manejo de parámetros URL (`?registro=true`)

### `nav.js`
Navegación del navbar:
- `navegar(seccion)` — maneja Inicio, Catálogo, Mis Pedidos, Favoritos, Ofertas
- `renderCatalogo()` — muestra productos agrupados por categoría
- `renderFavoritos()` — muestra productos marcados como favoritos
- `abrirModalPedidos()` — combina pedidos del historial local con los demo

### `carrito.js`
- `agregarAlCarrito()`, `cambiarCantidad()`, `eliminarItem()`
- `renderCarrito()` — actualiza el panel lateral con precios en COP
- `abrirCarrito()` / `cerrarCarrito()`

### `productos.js`
- `renderProductos(lista)` — genera el grid de tarjetas con avisos de stock
- `filtrar(cat)` — filtra por categoría
- `buscarProductos(query)` — búsqueda en tiempo real con dropdown
- `abrirDetalle(idx)` — abre el modal de detalle con rating y reseñas
- `formatCOP(valor)` — formatea precios en pesos colombianos

### `pago.js`
- `abrirPago()` — verifica sesión antes de abrir; si no hay sesión muestra modal de registro requerido
- `seleccionarMetodo()` — Nequi o Bancolombia
- `confirmarPago()` — valida datos, simula procesamiento, guarda en historial y abre "Mis Pedidos"
- `finalizarYCerrar()` — cierra el modal y muestra el historial actualizado

### `historial.js`
- `guardarPedidoEnHistorial()` — persiste el pedido en `localStorage`
- `abrirHistorial()` / `cerrarHistorial()` — modal de historial
- `renderHistorial()` — lista de compras con opciones de recompra y devolución
- `recomprar(idx)` — agrega los mismos productos al carrito

### `resenas.js`
- `resenasDB{}` — almacén en memoria con reseñas demo precargadas
- `renderResenas(nombre)` — muestra resumen, distribución de estrellas y formulario
- `seleccionarEstrella()` — interacción hover/clic en estrellas
- `enviarResena()` — valida y guarda la nueva reseña

### `chatia.js`
- `conocimiento[]` — base de conocimiento con 18 temas (envíos, tallas, pagos, etc.)
- `buscarRespuesta(msg)` — búsqueda por tags en el mensaje del usuario
- `abrirChat()` / `cerrarChat()` — toggle del panel
- `enviarMensajeChat()` — procesa el mensaje y responde con delay simulado
- `preguntaRapida(texto)` — botones de sugerencias rápidas

### `admin.js`
- `cargarAdmin()` — inicializa el dashboard con estadísticas y alertas
- `mostrarAlertasStock()` — detecta productos sin stock o con stock ≤ 5
- `renderTablaProductos()`, `renderTablaPedidosDash()`, `renderTablaPedidosFull()`, `renderTablaUsuarios()`
- `abrirModalProducto()`, `guardarProducto()`, `eliminarProducto()`
- `filtrarReporte(periodo)` — actualiza todas las gráficas y KPIs
- `exportarReporte()` — descarga CSV con los datos del período seleccionado

---

## Modelos PHP

### `models/Usuario.php`
| Método | Descripción |
|---|---|
| `registrar(...)` | Crea un nuevo usuario con contraseña hasheada (bcrypt) |
| `login($correo, $password)` | Verifica credenciales y retorna datos del usuario con su rol |
| `obtenerTodos()` | Lista todos los usuarios con JOIN a roles |
| `obtenerPorId($id)` | Obtiene un usuario específico |
| `actualizar(...)` | Actualiza datos del perfil |
| `eliminar($id)` | Elimina un usuario |

### `models/Producto.php`
| Método | Descripción |
|---|---|
| `obtenerTodos()` | Lista todos los productos |
| `obtenerPorCategoria($cat)` | Filtra por categoría |
| `obtenerPorId($id)` | Obtiene un producto específico |
| `buscar($query)` | Búsqueda por nombre, categoría o descripción |
| `crear(...)` | Inserta un nuevo producto |
| `editar(...)` | Actualiza un producto existente |
| `eliminar($id)` | Elimina un producto |
| `reducirStock($id, $cantidad)` | Descuenta unidades del stock |

### `models/Pedido.php`
| Método | Descripción |
|---|---|
| `crear($usuario_id, $items, $total)` | Crea pedido con transacción (pedido + detalle) |
| `obtenerPorUsuario($id)` | Pedidos de un cliente específico |
| `obtenerTodos()` | Todos los pedidos con datos del cliente |
| `obtenerDetalle($pedido_id)` | Ítems de un pedido específico |
| `cambiarEstado($pedido_id, $estado)` | Actualiza el estado del pedido |

---

## Controladores PHP

Los controladores exponen una API REST simple mediante el parámetro `?accion=`:

### `controllers/UsuarioController.php`
| Acción | Método | Descripción |
|---|---|---|
| `registrar` | POST | Crea un nuevo usuario |
| `login` | POST | Inicia sesión y guarda en `$_SESSION` |
| `listar` | GET | Lista usuarios (solo admin) |
| `logout` | POST | Destruye la sesión |
| `actualizar` | PUT | Actualiza perfil del usuario autenticado |

### `controllers/ProductoController.php`
| Acción | Método | Descripción |
|---|---|---|
| `listar` | GET | Lista todos o filtra por `?categoria=` |
| `buscar` | GET | Búsqueda por `?q=texto` |
| `detalle` | GET | Obtiene un producto por `?id=` |
| `crear` | POST | Crea producto (solo admin) |
| `editar` | PUT | Edita producto por `?id=` (solo admin) |
| `eliminar` | DELETE | Elimina producto por `?id=` (solo admin) |

### `controllers/PedidoController.php`
| Acción | Método | Descripción |
|---|---|---|
| `crear` | POST | Crea pedido con sus ítems |
| `mis-pedidos` | GET | Pedidos del usuario autenticado |
| `listar` | GET | Todos los pedidos (solo admin) |
| `detalle` | GET | Detalle de un pedido por `?id=` |
| `estado` | PUT | Cambia estado del pedido (solo admin) |

---

## Funcionalidades

### Para el cliente
| Funcionalidad | Descripción |
|---|---|
| 🛍️ Catálogo | 42 productos en 7 categorías con fotos, precios COP y stock |
| 🔍 Buscador | Búsqueda en tiempo real con dropdown de resultados |
| 🛒 Carrito | Agregar, modificar cantidad y eliminar productos |
| 💳 Pago | Nequi o Bancolombia con validación de datos |
| 📦 Mis Pedidos | Historial con estado en tiempo real |
| ❤️ Favoritos | Guardar productos para después |
| ⭐ Reseñas | Calificar y comentar productos comprados |
| 🤖 Sara (IA) | Asistente virtual con respuestas inmediatas |
| ↩️ Devoluciones | Formulario de solicitud de cambio o reembolso |
| 🔔 Stock bajo | Aviso visual cuando quedan pocas unidades |

### Para el administrador
| Funcionalidad | Descripción |
|---|---|
| 📊 Dashboard | KPIs, gráficas y pedidos recientes |
| 📦 Productos | CRUD completo con búsqueda |
| 🛒 Pedidos | Ver todos y cambiar estado |
| 👥 Usuarios | Lista de clientes registrados |
| 📈 Reportes | Ventas por período, categorías, top productos, exportar CSV |
| ⚠️ Alertas stock | Notificación automática de productos sin stock o stock bajo |

---

## Credenciales de Acceso

### Administrador
```
Correo:     nicolassalinas786@gmail.com
Contraseña: Nicolas123
```

### Clientes demo (requieren BD activa)
```
carlos@demo.com  /  (contraseña en BD)
ana@demo.com     /  (contraseña en BD)
```

> **Nota:** Los clientes demo tienen contraseñas hasheadas con valores de ejemplo en el SQL. Para probar el registro de clientes, crear una cuenta nueva desde `registro.php`.

---

## Flujo de Usuario

### Cliente nuevo
```
index.php → Ver catálogo → Agregar al carrito
→ Finalizar compra → Modal: "Inicia sesión"
→ registro.php → 3 pasos → login.php
→ index.php → Finalizar compra → Elegir método de pago
→ Ingresar datos → Confirmar → Ver en "Mis Pedidos"
```

### Cliente registrado
```
login.php → index.php (tienda)
→ Explorar / Buscar / Filtrar
→ Ver detalle → Seleccionar talla → Agregar al carrito
→ Finalizar compra → Nequi o Bancolombia
→ Confirmar pago → Mis Pedidos (estado: pendiente)
```

### Administrador
```
login.php → admin.php (panel)
→ Dashboard (KPIs + alertas de stock)
→ Gestionar productos / pedidos / usuarios
→ Ver reportes → Exportar CSV
→ Ver tienda (botón "Ver tienda")
```

---

## URL de Acceso

```
http://localhost:8081/proyecto_nicolas/public/login.php
```

> Reemplazar `8081` con el puerto que muestre Laragon en Apache.

---

*Documentación generada para el proyecto Salinas Original — 2025*

---

# 🔧 Guía de Errores — Qué pasa si se rompe algo y cómo solucionarlo

> Cada sección explica: **qué hace el módulo**, **por qué se puede dañar** y **cómo arreglarlo**.

---

## ❌ Se dañó: La conexión a la base de datos

### Qué hace
`config/database.php` conecta PHP con MySQL. Si falla, **todo lo que use la BD deja de funcionar**: login de clientes, registro, pedidos.

### Por qué se daña
- MySQL no está corriendo en Laragon
- El puerto está mal — Laragon usa **3320**, no 3306
- La base de datos `salinas_db` no existe (no se ejecutó el SQL)
- Se cambió el usuario o contraseña de MySQL

### Cómo se ve el error
```
Fatal error: Uncaught mysqli_sql_exception: No se puede establecer una conexión
```

### Cómo solucionarlo
1. Abrir Laragon → verificar que MySQL diga **"started"**
2. Revisar `config/database.php`:
```php
define('DB_HOST',     '127.0.0.1');
define('DB_PORT',     3320);   // ← Puerto de Laragon
define('DB_USER',     'root');
define('DB_PASSWORD', '');
define('DB_NAME',     'salinas_db');
```
3. Si la BD no existe: HeidiSQL → ejecutar `sql/salinas_db.sql`

---

## ❌ Se dañó: El login no funciona

### Qué hace
`public/login.php` recibe correo y contraseña por POST. Primero verifica si es admin con las constantes de `config/config.php`. Si no, consulta la BD con `models/Usuario.php → login()`.

### Flujo lógico
```
POST correo + password
    ↓
¿Es admin? (correo === ADMIN_EMAIL && password === ADMIN_PASS)
    ├── SÍ → $_SESSION['rol'] = 'admin' → redirige a admin.php
    └── NO → consulta BD → password_verify() → $_SESSION → redirige a index.php
```

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `session_start()` eliminado de config.php | Sesión no se guarda, redirige en bucle | Agregar `session_start()` al inicio de `config/config.php` |
| Constantes de admin cambiadas | Admin no puede entrar | Revisar `ADMIN_EMAIL` y `ADMIN_PASS` en `config/config.php` |
| BD sin conexión | Cliente no puede entrar | Ver sección anterior |
| `header()` después de un `echo` | "Cannot modify header information" | Eliminar cualquier salida antes de `header()` |

---

## ❌ Se dañó: El registro de usuarios falla

### Qué hace
`public/registro.php` valida 3 pasos en JS, luego envía POST a PHP que llama `models/Usuario.php → registrar()`. Inserta en `usuarios` con `id_rol = 1`.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| Tabla `roles` vacía | Error de FK al insertar | Ejecutar: `INSERT INTO roles (nombre) VALUES ('cliente'), ('admin');` |
| BD sin conexión | "No se puede conectar a la base de datos" | Iniciar MySQL en Laragon |
| Correo duplicado | "El correo ya está registrado" | Usar otro correo o limpiar la tabla |
| Campo `codigo_postal` muy largo | Error de BD | Máximo 10 caracteres |

---

## ❌ Se dañó: Los productos no aparecen en la tienda

### Qué hace
`datos.js` define `catalogoProductos[]`. `productos.js → renderProductos()` genera el HTML del grid y lo inserta en `#grid-productos`.

### Flujo lógico
```
index.php carga scripts → datos.js define catalogoProductos[]
    ↓
app.js llama renderProductos(catalogoProductos)
    ↓
productos.js genera HTML → inserta en #grid-productos
```

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `datos.js` no carga | "catalogoProductos is not defined" en consola | Verificar `<script src="js/datos.js">` como primer script |
| Error de sintaxis en datos.js | Todos los scripts fallan | Abrir F12 → Consola → ver el error exacto |
| Orden de scripts incorrecto | "renderProductos is not defined" | El orden correcto es: datos → carrito → productos → registro → usuario → admin → app → nav → pago → resenas → historial → chatia |
| `#grid-productos` eliminado del HTML | Grid no aparece | Restaurar el div con ese ID en index.php |

---

## ❌ Se dañó: Las imágenes están en blanco

### Qué hace
Cada producto tiene `img` con URL de Unsplash. Si falla, el `onerror` del `<img>` muestra un placeholder con el color de la categoría.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| URL de Unsplash expirada | Imagen en blanco | Reemplazar URL en `datos.js` |
| Sin internet | Todas las imágenes en blanco | Usar imágenes locales en `/img/` con ruta `../img/nombre.jpg` |
| URL mal escrita | Error 404 | Revisar la URL en `datos.js` |

---

## ❌ Se dañó: El carrito no funciona

### Qué hace
`carrito.js` mantiene `carrito[]` en memoria. `agregarDesdeDetalle()` en `productos.js` agrega al array y llama `renderCarrito()` para actualizar el panel.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `carrito.js` no carga antes de `productos.js` | "carrito is not defined" | Verificar orden de scripts |
| `#carrito-items` eliminado del HTML | Panel no se actualiza | Restaurar el div en index.php |
| No se seleccionó talla | "Selecciona una talla" | Normal — el usuario debe elegir talla |

---

## ❌ Se dañó: El pago no procesa

### Qué hace
`pago.js` maneja 3 pasos: método → datos → confirmar. Al confirmar, espera 2 segundos, guarda en `localStorage` y abre "Mis Pedidos".

### Flujo lógico
```
abrirPago()
    ↓
¿Hay sesión en sessionStorage? → NO → modal "Inicia sesión"
    ↓ SÍ
Paso 1: Nequi o Bancolombia
    ↓
Paso 2: datos del método
    ↓
confirmarPago() → valida → setTimeout 2s → guardarPedidoEnHistorial() → abrirModalPedidos()
```

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `historial.js` carga después de `pago.js` | "guardarPedidoEnHistorial is not defined" | Verificar orden de scripts |
| `nav.js` carga después de `pago.js` | "abrirModalPedidos is not defined" | Verificar orden de scripts |
| `sessionStorage` vacío | Siempre pide login | Verificar que `index.php` inyecte la sesión PHP en sessionStorage |
| Carrito vacío | `abrirPago()` no hace nada | Agregar productos primero |

---

## ❌ Se dañó: El panel Admin no carga

### Qué hace
`admin.php` verifica `$_SESSION['rol'] === 'admin'`. Si no es admin, redirige. Luego carga `datos.js` y `admin.js` para las tablas.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| Sesión sin rol 'admin' | Redirige a login.php | Iniciar sesión con credenciales de admin |
| `session_start()` eliminado | `$_SESSION` vacío | Restaurar en `config/config.php` |
| `datos.js` con error | Tablas vacías | F12 → Consola → ver error |
| `#panel-reportes` eliminado del HTML | `cambiarPanel('reportes')` falla | Restaurar el div en admin.php |

---

## ❌ Se dañó: Los reportes no muestran datos

### Qué hace
`admin.js → renderReporte(periodo)` lee `reporteData[periodo]` con datos demo y genera gráficas de barras, distribución por categoría, top productos y tabla.

### Flujo lógico
```
cambiarPanel('reportes') → renderReporte('semana')
    ↓
Lee reporteData['semana'] → actualiza KPIs → genera barras HTML → llena tablas
```

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `reporteData` eliminado de admin.js | "reporteData is not defined" | Restaurar el objeto en `admin.js` |
| `#panel-reportes` no existe en HTML | Panel no aparece | Restaurar el div en `admin.php` |
| `periodoActual` no inicializado | Botones de filtro no funcionan | Agregar `let periodoActual = 'semana';` en `admin.js` |
| `filtrarReporte()` eliminada | Botones no responden | Restaurar la función en `admin.js` |

---

## ❌ Se dañó: El chat de Sara no funciona

### Qué hace
`chatia.js` tiene una base de 19 temas. `buscarRespuesta()` normaliza el texto (minúsculas, sin tildes) y busca en los `tags[]`. También tiene `respuestaContextual()` que lee el carrito, historial y sesión.

### Flujo lógico
```
Usuario escribe → enviarMensajeChat()
    ↓
agregarMensaje('usuario') → mostrarEscribiendo()
    ↓
setTimeout(400-900ms) → buscarRespuesta()
    ├── respuestaContextual() → carrito / historial / sesión
    └── base de conocimiento → tags[]
    ↓
agregarMensaje('bot')
```

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| Panel sin `display:none` | Chat se abre solo al cargar | Agregar `style="display:none !important"` al `#chat-panel` |
| `chatia.js` no carga | Botón no responde | Verificar `<script src="js/chatia.js">` en index.php |
| `abrirChat()` eliminada | Error al hacer clic | Restaurar la función en `chatia.js` |
| `carrito` no definido | Error al preguntar por carrito | Verificar que `carrito.js` cargue antes de `chatia.js` |

---

## ❌ Se dañó: El historial de compras está vacío

### Qué hace
`historial.js` guarda pedidos en `localStorage['salinas_historial']`. Al abrir el modal, lee ese array y lo renderiza con estado, productos y total.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `guardarPedidoEnHistorial()` no se llama en pago.js | Pedido no aparece | Verificar el `setTimeout` en `confirmarPago()` de `pago.js` |
| `localStorage` limpiado | Historial vacío | Normal si se borró el caché; no tiene solución permanente sin BD |
| `historial.js` no carga | Modal no abre | Verificar el `<script>` en index.php |
| `#modal-historial` eliminado | Modal no aparece | Restaurar el div en index.php |

---

## ❌ Se dañó: Las alertas de stock no aparecen en el admin

### Qué hace
`admin.js → mostrarAlertasStock()` filtra `catalogoProductos[]` buscando `stock === 0` o `stock <= 5`. Genera HTML en `#alertas-stock`.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `#alertas-stock` eliminado del HTML | Alertas no aparecen | Restaurar el div en `admin.php` dentro de `panel-dashboard` |
| `mostrarAlertasStock()` no se llama | Nunca aparecen alertas | Agregar la llamada en el `<script>` al final de `admin.php` |
| `mostrarAlertasStock()` eliminada de admin.js | Error en consola | Restaurar la función en `admin.js` |

---

## ❌ Se dañó: Las reseñas no se guardan

### Qué hace
`resenas.js` mantiene `resenasDB{}` en memoria. `enviarResena()` valida estrellas (mínimo 1), nombre y comentario (mínimo 10 caracteres), luego hace `unshift` al array y re-renderiza.

### Por qué se daña y cómo solucionarlo
| Causa | Síntoma | Solución |
|---|---|---|
| `resenas.js` no carga | Sección de reseñas no aparece | Verificar `<script src="js/resenas.js">` en index.php |
| `#resenas-contenedor` eliminado | `renderResenas()` no hace nada | Restaurar el div en el modal de detalle en index.php |
| `estrellasSeleccionadas` no se inicializa | Error al enviar | Agregar `let estrellasSeleccionadas = 0;` en `resenas.js` |

---

## 🛠️ Comandos de diagnóstico rápido (F12 → Consola)

```javascript
// ¿Cuántos productos hay cargados?
console.log(catalogoProductos.length);

// ¿Hay sesión activa?
console.log(sessionStorage.getItem('salinas_usuario'));

// ¿Qué hay en el historial?
console.log(JSON.parse(localStorage.getItem('salinas_historial')));

// ¿Qué hay en el carrito?
console.log(carrito);

// ¿Cuáles son los favoritos?
console.log([...favoritosSet]);
```

## 📌 Reglas que NUNCA se deben romper

1. **El orden de los scripts en index.php** — cada uno depende del anterior
2. **Los IDs del HTML** — los scripts buscan elementos por ID exacto (`#grid-productos`, `#carrito-items`, etc.)
3. **Los nombres de funciones** — están referenciados en el HTML con `onclick="funcion()"`
4. **`session_start()` en config.php** — debe ser la primera línea ejecutable
5. **Los precios en datos.js son enteros COP** — no usar decimales
6. **`config/config.php` con `require_once`** — nunca `require` a secas (evita doble inclusión)

---

*Guía de errores — Proyecto Salinas Original — 2025*
