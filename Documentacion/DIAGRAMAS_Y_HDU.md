# 📊 Diagramas, Historias de Usuario (HDU) y Anexos — Salinas Original

Este archivo unifica la documentación complementaria del proyecto (diagramas UML, historias de usuario, requerimientos y anexos).

---

## 📋 1. Historias de Usuario (HDU)

### HDU-01: Autenticación de Usuarios
- **Como:** Cliente o Administrador
- **Quiero:** Iniciar sesión con mi correo y contraseña
- **Para:** Acceder a mis compras o gestionar la tienda según mi rol.

### HDU-02: Exploración de Catálogo y Filtros
- **Como:** Cliente
- **Quiero:** Filtrar productos por categoría (Buzos, Camisas, Chaquetas, etc.) y buscar en tiempo real
- **Para:** Encontrar rápidamente la prenda de mi interés.

### HDU-03: Carrito de Compras y Selección de Talla
- **Como:** Cliente
- **Quiero:** Seleccionar la talla, cantidad y agregar productos al carrito
- **Para:** Calcular el subtotal en COP y procesar la compra.

### HDU-04: Simulación de Pago (Nequi / Bancolombia)
- **Como:** Cliente
- **Quiero:** Seleccionar un método de pago digital y confirmar mi pedido
- **Para:** Completar la transacción e ingresar al historial de compras.

### HDU-05: Panel de Gestión de Administrador
- **Como:** Administrador
- **Quiero:** Consultar KPIs de ventas, gestionar inventario (CRUD) y cambiar estados de pedidos
- **Para:** Mantener el control operativo de la tienda en tiempo real.

---

## 📐 2. Diagramas de Arquitectura y UML

### Diagrama Entidad-Relación (ER)
```
  [roles] 1 ──── N [usuarios] 1 ──── N [pedidos] 1 ──── N [pedido_detalle] N ──── 1 [productos]
                        │                                                                │
                        └────────────────────── N [favoritos] N ─────────────────────────┘
```

### Flujo del Sistema (Frontend ↔ Controller ↔ Model ↔ MySQL)
```
[Navegador (JS)] ─── Fetch/POST API ───> [Controlador PHP]
                                                │
[Respuesta JSON] <─── Data/Resultados ─── [Modelo PHP]
                                                │
                                         [MySQL (salinas_db)]
```

---

## 📑 3. Archivos y Anexos de Referencia

Los archivos originales se encuentran en el directorio principal de documentación:
- `Documento de requerimientos de software.docx.pdf`: Especificación de requisitos funcionales y no funcionales.
- `HISTORIAS DE USUARIO ANDREA.xls` y `Historias de Usuarios .pdf`: Requerimientos detallados por rol de usuario.
- `diagramas UML/` y `patron/`: Esquemas de modelos UML e implementación de patrones de diseño.
- `Nicolas Andres Cortes Salinas.pdf`: Documento de autoría y entrega del proyecto.
