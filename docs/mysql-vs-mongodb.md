# Comparativa: Antes (MySQL) vs Ahora (MongoDB)

Este documento resume las diferencias de modelo y acceso a datos entre la versión original con MySQL y la versión actual con MongoDB.

## Enfoque de modelado

- MySQL:
  - Normalización 3FN, múltiples tablas y relaciones con FK.
  - JOINs para lecturas combinadas.
  - SP/Views para reportes complejos.
- MongoDB:
  - Colecciones por entidad principal.
  - Referencias por `ObjectId` y agregaciones `$lookup` para enriquecer vistas.
  - Documentos embebidos donde conviene (líneas de factura dentro de `facturas_venta`).

## Mapeo de entidades

| Dominio | MySQL (antes) | MongoDB (actual) |
|---|---|---|
| Categorías | Tabla `categorias` | Colección `categorias` |
| Proveedores | Tabla `proveedores` | Colección `proveedores` |
| Productos | Tabla `productos` (+ FK a categorías y proveedores) | Colección `productos` con `categoria_id` y `proveedor_id` (ObjectId) |
| Clientes | Tabla `clientes` | Colección `clientes` |
| Usuarios | Tabla `usuarios` | Colección `usuarios` |
| Mov. Inventario | Tabla `movimientos_inventario` | Colección `movimientos_inventario` |
| Facturas | `facturas_venta` + `detalle_factura` | Colección `facturas_venta` con `detalles[]` embebidos |

## Consultas clave (equivalencias)

- Productos con su categoría y proveedor
  - MySQL: `SELECT ... FROM productos p JOIN categorias c ON ... JOIN proveedores pr ON ...`
  - MongoDB: Aggregation con dos `$lookup` y `$addFields` para exponer `categoria_nombre` y `proveedor_nombre`.

- Reporte de stock bajo
  - MySQL: Vista con `CASE` calculando estado de stock.
  - MongoDB: `$match` con `$expr: { $lte: ["$stock_actual", "$stock_minimo"] }` + `$lookup` si se requiere información relacionada.

- Ventas por rango de fechas con estadísticas
  - MySQL: Stored Procedure que retorna detalle + agregados.
  - MongoDB: Pipeline con `$match` por `fecha_emision` y `$group` para `total_ventas`, `ingresos_totales`, `promedio_venta`, etc.

## Cambios de diseño relevantes

- Detalles embebidos en `facturas_venta`:
  - Pros: lectura rápida de una factura completa, menos viajes a BD.
  - Contras: actualizar un producto no reescribe históricos (diseño intencional para auditoría).

- Índices:
  - Se mantuvieron restricciones de unicidad: `codigo` (producto), `numero_factura`, `usuario`, `numero_identificacion` (cliente).
  - Índices funcionales para rendimiento en filtros frecuentes (`fecha_emision`, `stock_actual`, refs por `ObjectId`).

- Transacciones:
  - En MySQL eran la base para consistencia.
  - En MongoDB se aplican actualizaciones atómicas y validaciones de stock por documento; el flujo implementado reduce la necesidad de transacciones multi-documento.

## Lecciones y recomendaciones

- Usar referencias y `$lookup` solo en vistas que lo necesiten; evitar sobre-join si no aporta al caso de uso.
- Embebido es útil cuando el ciclo de vida es junto (factura + líneas), y se consultan siempre en conjunto.
- Mantener índices alineados a los filtros y ordenamientos reales de UI.
- Si se requiere consistencia multi-documento fuerte, considerar sesiones/transactions con un Replica Set.
