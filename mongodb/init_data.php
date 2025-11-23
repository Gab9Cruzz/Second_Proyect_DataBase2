<?php
require_once __DIR__ . '/../vendor/autoload.php';

echo "🚀 Inicializando Base de Datos MongoDB\n";
echo "======================================\n\n";

try {
    $client = new MongoDB\Client("mongodb://localhost:27017");
    $db = $client->selectDatabase('inventario_tienda');
    
    echo "✅ Conectado a MongoDB\n";
    echo "📦 Base de Datos: inventario_tienda\n\n";

    echo "🗑️  Limpiando colecciones existentes...\n";
    $collections = ['categorias', 'proveedores', 'productos', 'clientes', 'usuarios', 'movimientos_inventario', 'facturas_venta'];
    foreach ($collections as $coll) {
        $db->dropCollection($coll);
    }
    echo "✅ Colecciones limpiadas\n\n";

    echo "📝 Insertando categorías...\n";
    $categorias = $db->selectCollection('categorias');
    $categorias_docs = [
        ['nombre' => 'Camisetas', 'descripcion' => 'Camisetas de diferentes estilos y marcas', 'fecha_creacion' => new MongoDB\BSON\UTCDateTime()],
        ['nombre' => 'Pantalones', 'descripcion' => 'Pantalones casuales y formales', 'fecha_creacion' => new MongoDB\BSON\UTCDateTime()],
        ['nombre' => 'Vestidos', 'descripcion' => 'Vestidos para toda ocasión', 'fecha_creacion' => new MongoDB\BSON\UTCDateTime()],
        ['nombre' => 'Zapatos', 'descripcion' => 'Calzado deportivo y casual', 'fecha_creacion' => new MongoDB\BSON\UTCDateTime()],
        ['nombre' => 'Accesorios', 'descripcion' => 'Correas, billeteras y más', 'fecha_creacion' => new MongoDB\BSON\UTCDateTime()]
    ];
    $result_cat = $categorias->insertMany($categorias_docs);
    $cat_ids = $result_cat->getInsertedIds();
    echo "   ✓ " . count($cat_ids) . " categorías creadas\n\n";

    echo "📝 Insertando proveedores...\n";
    $proveedores = $db->selectCollection('proveedores');
    $proveedores_docs = [
        [
            'nombre' => 'Textiles del Norte',
            'ruc' => '1234567890001',
            'telefono' => '0987654321',
            'email' => 'contacto@textilesnorte.com',
            'direccion' => 'Av. Industrial 123',
            'ciudad' => 'Quito',
            'provincia' => 'Pichincha',
            'pais' => 'Ecuador',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'nombre' => 'Moda Express',
            'ruc' => '1234567890002',
            'telefono' => '0998765432',
            'email' => 'ventas@modaexpress.com',
            'direccion' => 'Calle Principal 456',
            'ciudad' => 'Guayaquil',
            'provincia' => 'Guayas',
            'pais' => 'Ecuador',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'nombre' => 'Calzado Premium',
            'ruc' => '1234567890003',
            'telefono' => '0976543210',
            'email' => 'info@calzadopremium.com',
            'direccion' => 'Av. Central 789',
            'ciudad' => 'Cuenca',
            'provincia' => 'Azuay',
            'pais' => 'Ecuador',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ]
    ];
    $result_prov = $proveedores->insertMany($proveedores_docs);
    $prov_ids = $result_prov->getInsertedIds();
    echo "   ✓ " . count($prov_ids) . " proveedores creados\n\n";

    echo "📝 Insertando productos...\n";
    $productos = $db->selectCollection('productos');
    $productos_docs = [
        [
            'codigo' => 'PROD0001',
            'nombre' => 'Camiseta Polo Azul',
            'descripcion' => 'Camiseta polo de algodón 100%',
            'marca' => 'Nike',
            'categoria_id' => $cat_ids[0],
            'proveedor_id' => $prov_ids[0],
            'precio_compra' => 15.50,
            'precio_venta' => 25.00,
            'stock_actual' => 50,
            'stock_minimo' => 10,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0002',
            'nombre' => 'Jean Clásico Negro',
            'descripcion' => 'Pantalón jean negro corte clásico',
            'marca' => 'Levis',
            'categoria_id' => $cat_ids[1],
            'proveedor_id' => $prov_ids[1],
            'precio_compra' => 25.00,
            'precio_venta' => 45.00,
            'stock_actual' => 30,
            'stock_minimo' => 15,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0003',
            'nombre' => 'Vestido Floral',
            'descripcion' => 'Vestido con estampado floral',
            'marca' => 'Zara',
            'categoria_id' => $cat_ids[2],
            'proveedor_id' => $prov_ids[1],
            'precio_compra' => 30.00,
            'precio_venta' => 55.00,
            'stock_actual' => 20,
            'stock_minimo' => 8,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0004',
            'nombre' => 'Zapatillas Deportivas',
            'descripcion' => 'Zapatillas para running',
            'marca' => 'Adidas',
            'categoria_id' => $cat_ids[3],
            'proveedor_id' => $prov_ids[2],
            'precio_compra' => 45.00,
            'precio_venta' => 75.00,
            'stock_actual' => 3,
            'stock_minimo' => 10,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0005',
            'nombre' => 'Billetera de Cuero',
            'descripcion' => 'Billetera de cuero genuino',
            'marca' => 'Fossil',
            'categoria_id' => $cat_ids[4],
            'proveedor_id' => $prov_ids[1],
            'precio_compra' => 20.00,
            'precio_venta' => 35.00,
            'stock_actual' => 0,
            'stock_minimo' => 5,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0006',
            'nombre' => 'Camiseta Básica Blanca',
            'descripcion' => 'Camiseta básica de algodón',
            'marca' => 'H&M',
            'categoria_id' => $cat_ids[0],
            'proveedor_id' => $prov_ids[0],
            'precio_compra' => 8.00,
            'precio_venta' => 15.00,
            'stock_actual' => 100,
            'stock_minimo' => 20,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0007',
            'nombre' => 'Pantalón Deportivo',
            'descripcion' => 'Pantalón deportivo con bolsillos',
            'marca' => 'Puma',
            'categoria_id' => $cat_ids[1],
            'proveedor_id' => $prov_ids[1],
            'precio_compra' => 18.00,
            'precio_venta' => 32.00,
            'stock_actual' => 4,
            'stock_minimo' => 12,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'codigo' => 'PROD0008',
            'nombre' => 'Zapatos Formales',
            'descripcion' => 'Zapatos de vestir para hombre',
            'marca' => 'Clarks',
            'categoria_id' => $cat_ids[3],
            'proveedor_id' => $prov_ids[2],
            'precio_compra' => 50.00,
            'precio_venta' => 85.00,
            'stock_actual' => 15,
            'stock_minimo' => 8,
            'iva' => 15.00,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'fecha_actualizacion' => new MongoDB\BSON\UTCDateTime()
        ]
    ];
    $result_prod = $productos->insertMany($productos_docs);
    echo "   ✓ " . count($result_prod->getInsertedIds()) . " productos creados\n\n";

    echo "📝 Insertando clientes...\n";
    $clientes = $db->selectCollection('clientes');
    $clientes_docs = [
        [
            'tipo_identificacion' => 'cedula',
            'numero_identificacion' => '1234567890',
            'nombres' => 'Juan Carlos',
            'apellidos' => 'Pérez González',
            'telefono' => '0987654321',
            'email' => 'juan.perez@email.com',
            'direccion' => 'Calle Principal 456',
            'ciudad' => 'Quito',
            'provincia' => 'Pichincha',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'tipo_identificacion' => 'cedula',
            'numero_identificacion' => '0987654321',
            'nombres' => 'María Fernanda',
            'apellidos' => 'García López',
            'telefono' => '0998765432',
            'email' => 'maria.garcia@email.com',
            'direccion' => 'Av. América 789',
            'ciudad' => 'Guayaquil',
            'provincia' => 'Guayas',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ],
        [
            'tipo_identificacion' => 'ruc',
            'numero_identificacion' => '1234567890001',
            'nombres' => 'Carlos Alberto',
            'apellidos' => 'Rodríguez Morales',
            'telefono' => '0976543210',
            'email' => 'carlos.rodriguez@email.com',
            'direccion' => 'Calle Larga 321',
            'ciudad' => 'Cuenca',
            'provincia' => 'Azuay',
            'fecha_registro' => new MongoDB\BSON\UTCDateTime()
        ]
    ];
    $result_cli = $clientes->insertMany($clientes_docs);
    $cli_ids = $result_cli->getInsertedIds();
    echo "   ✓ " . count($cli_ids) . " clientes creados\n\n";

    echo "📝 Insertando usuarios...\n";
    $usuarios = $db->selectCollection('usuarios');
    $usuarios_docs = [
        [
            'usuario' => 'admin',
            'password' => password_hash('admin', PASSWORD_BCRYPT),
            'nombre_completo' => 'Administrador del Sistema',
            'email' => 'admin@tienda.com',
            'rol' => 'admin',
            'activo' => true,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'ultimo_acceso' => null
        ],
        [
            'usuario' => 'vendedor',
            'password' => password_hash('vendedor', PASSWORD_BCRYPT),
            'nombre_completo' => 'Vendedor de la Tienda',
            'email' => 'vendedor@tienda.com',
            'rol' => 'vendedor',
            'activo' => true,
            'fecha_creacion' => new MongoDB\BSON\UTCDateTime(),
            'ultimo_acceso' => null
        ]
    ];
    $result_usr = $usuarios->insertMany($usuarios_docs);
    echo "   ✓ " . count($result_usr->getInsertedIds()) . " usuarios creados\n\n";

    echo "🔧 Creando índices...\n";
    
    $categorias->createIndex(['nombre' => 1], ['unique' => true]);
    echo "   ✓ Índice en categorias.nombre\n";
    
    $proveedores->createIndex(['nombre' => 1]);
    $proveedores->createIndex(['ruc' => 1], ['unique' => true, 'sparse' => true]);
    echo "   ✓ Índices en proveedores\n";
    
    $productos->createIndex(['codigo' => 1], ['unique' => true]);
    $productos->createIndex(['nombre' => 1]);
    $productos->createIndex(['stock_actual' => 1]);
    $productos->createIndex(['categoria_id' => 1]);
    $productos->createIndex(['proveedor_id' => 1]);
    echo "   ✓ Índices en productos\n";
    
    $clientes->createIndex(['numero_identificacion' => 1], ['unique' => true]);
    $clientes->createIndex(['nombres' => 1, 'apellidos' => 1]);
    echo "   ✓ Índices en clientes\n";
    
    $usuarios->createIndex(['usuario' => 1], ['unique' => true]);
    $usuarios->createIndex(['activo' => 1]);
    echo "   ✓ Índices en usuarios\n";
    
    $movimientos = $db->selectCollection('movimientos_inventario');
    $movimientos->createIndex(['producto_id' => 1]);
    $movimientos->createIndex(['fecha_movimiento' => -1]);
    echo "   ✓ Índices en movimientos_inventario\n";
    
    $facturas = $db->selectCollection('facturas_venta');
    $facturas->createIndex(['numero_factura' => 1], ['unique' => true]);
    $facturas->createIndex(['fecha_emision' => -1]);
    $facturas->createIndex(['cliente_id' => 1]);
    echo "   ✓ Índices en facturas_venta\n\n";

    echo "✅ ¡Inicialización completada exitosamente!\n\n";
    echo "📊 Resumen:\n";
    echo "   • Categorías: " . $categorias->countDocuments() . "\n";
    echo "   • Proveedores: " . $proveedores->countDocuments() . "\n";
    echo "   • Productos: " . $productos->countDocuments() . "\n";
    echo "   • Clientes: " . $clientes->countDocuments() . "\n";
    echo "   • Usuarios: " . $usuarios->countDocuments() . "\n\n";
    
    echo "🔐 Credenciales de acceso:\n";
    echo "   Admin:    usuario: admin    | password: admin\n";
    echo "   Vendedor: usuario: vendedor | password: vendedor\n\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
