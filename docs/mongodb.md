# Guía de MongoDB

Diseño de colecciones, campos clave, índices y ejemplos prácticos para este proyecto.

## Conexión

- Host: `mongodb://localhost:27017`
- Base: `inventario_tienda`
- Código: ver `config/conexion.php`

## Colecciones y campos

### categorias
- `_id` ObjectId
- `nombre` string (único)
- `descripcion` string
- `fecha_creacion` UTCDateTime

Índices:
- `{ nombre: 1 }` único

---

### proveedores
- `_id` ObjectId
- `nombre` string
- `ruc` string (único, opcional)
- `telefono` string
- `email` string
- `direccion` string
- `ciudad` string
- `provincia` string
- `pais` string
- `fecha_registro` UTCDateTime

Índices:
- `{ nombre: 1 }`
- `{ ruc: 1 }` único y `sparse: true`

---

### productos
- `_id` ObjectId
- `codigo` string (único)
- `nombre` string
- `descripcion` string
- `marca` string
- `precio_compra` double
- `precio_venta` double
- `iva` double
- `stock_actual` int
- `stock_minimo` int
- `categoria_id` ObjectId (ref categorias)
- `proveedor_id` ObjectId (ref proveedores)
- `fecha_creacion` UTCDateTime
- `fecha_actualizacion` UTCDateTime

Índices:
- `{ codigo: 1 }` único
- `{ nombre: 1 }`
- `{ stock_actual: 1 }`
- `{ categoria_id: 1 }`
- `{ proveedor_id: 1 }`

Consultas frecuentes:
- Búsqueda por nombre/marca/código con Regex (insensible a mayúsculas).
- Agregaciones con `$lookup` a `categorias` y `proveedores` para mostrar nombres.
- Reporte de stock bajo con expresión `$expr: { $lte: ["$stock_actual", "$stock_minimo"] }`.

---

### clientes
- `_id` ObjectId
- `tipo_identificacion` enum: cedula | ruc | pasaporte
- `numero_identificacion` string (único)
- `nombres` string
- `apellidos` string
- `telefono` string
- `email` string
- `direccion` string
- `ciudad` string
- `provincia` string
- `fecha_registro` UTCDateTime

Índices:
- `{ numero_identificacion: 1 }` único
- `{ nombres: 1, apellidos: 1 }`

Búsqueda compuesta:
- `$or` por nombres, apellidos, número de identificación
- `$regexMatch` sobre `$concat: ["$nombres", " ", "$apellidos"]`

---

### usuarios
- `_id` ObjectId
- `usuario` string (único)
- `password` string (bcrypt)
- `nombre_completo` string
- `email` string
- `rol` enum: admin | vendedor
- `activo` bool
- `fecha_creacion` UTCDateTime
- `ultimo_acceso` UTCDateTime|null

Índices:
- `{ usuario: 1 }` único
- `{ activo: 1 }`

Notas:
- El login actual valida usuario activo y acepta claves de demo `admin`/`vendedor` (ver `models/Usuario.php`).

---

### movimientos_inventario
- `_id` ObjectId
- `producto_id` ObjectId (ref productos)
- `tipo_movimiento` string: entrada | salida
- `cantidad` int
- `motivo` string
- `usuario` string
- `fecha_movimiento` UTCDateTime

Índices:
- `{ producto_id: 1 }`
- `{ fecha_movimiento: -1 }`

---

### facturas_venta
- `_id` ObjectId
- `numero_factura` string (único)
- `cliente_id` ObjectId (ref clientes)
- `fecha_emision` UTCDateTime
- `subtotal` double
- `iva_total` double
- `total` double
- `forma_pago` string
- `estado` string (ej. pagada)
- `observaciones` string
- `detalles` array embebido
  - `producto_id` ObjectId
  - `producto_nombre` string
  - `marca` string
  - `cantidad` int
  - `precio_unitario` double
  - `subtotal` double
  - `iva_porcentaje` double
  - `iva_valor` double
  - `total` double
- `fecha_creacion` UTCDateTime

Índices:
- `{ numero_factura: 1 }` único
- `{ fecha_emision: -1 }`
- `{ cliente_id: 1 }`

## Ejemplos útiles

### Obtener productos con nombre de categoría y proveedor
```php
$productos = $db->selectCollection('productos')->aggregate([
  ['$lookup' => ['from' => 'categorias', 'localField' => 'categoria_id', 'foreignField' => '_id', 'as' => 'categoria_info']],
  ['$lookup' => ['from' => 'proveedores', 'localField' => 'proveedor_id', 'foreignField' => '_id', 'as' => 'proveedor_info']],
  ['$addFields' => [
    'categoria_nombre' => ['$arrayElemAt' => ['$categoria_info.nombre', 0]],
    'proveedor_nombre' => ['$arrayElemAt' => ['$proveedor_info.nombre', 0]]
  ]],
  ['$sort' => ['nombre' => 1]]
]);
```

### Reporte de stock bajo
```php
$cursor = $db->selectCollection('productos')->aggregate([
  ['$match' => ['\$expr' => ['\$lte' => ['\$stock_actual', '\$stock_minimo']]]],
]);
```

### Insertar venta con detalles (idea general)
```php
$facturas = $db->selectCollection('facturas_venta');
$facturas->insertOne([
  'numero_factura' => 'FAC-20251123-0001',
  'cliente_id' => new MongoDB\BSON\ObjectId($clienteId),
  'fecha_emision' => new MongoDB\BSON\UTCDateTime(),
  'subtotal' => 100.0,
  'iva_total' => 15.0,
  'total' => 115.0,
  'forma_pago' => 'efectivo',
  'estado' => 'pagada',
  'detalles' => [
    [
      'producto_id' => new MongoDB\BSON\ObjectId($productoId),
      'producto_nombre' => 'Camiseta Básica Blanca',
      'marca' => 'H&M',
      'cantidad' => 2,
      'precio_unitario' => 10.0,
      'subtotal' => 20.0,
      'iva_porcentaje' => 15.0,
      'iva_valor' => 3.0,
      'total' => 23.0
    ]
  ],
  'fecha_creacion' => new MongoDB\BSON\UTCDateTime()
]);
```

## Buenas prácticas aplicadas

- Tipos BSON adecuados (`ObjectId`, `UTCDateTime`).
- Índices únicos en campos clave (código producto, número de factura, usuario, identificación cliente).
- Agregaciones con `$lookup` en lugar de JOINs.
- Embebido de detalles de factura para lectura rápida (trade-off consciente).
- Actualizaciones de stock con `$inc` y filtros de concurrencia (stock >= cantidad).
