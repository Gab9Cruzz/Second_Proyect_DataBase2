# Documentación General

Este documento resume la arquitectura, estructura y ejecución del sistema de inventario para una tienda de ropa.

## Arquitectura y stack

- Backend: PHP 8.x (sin framework)
- Base de Datos: MongoDB (localhost:27017)
- Librería MongoDB para PHP: mongodb/mongodb
- Servidor web: Apache (XAMPP)
- UI: Bootstrap 5 + Bootstrap Icons

## Estructura de carpetas

- `auth/` Formularios y flujos de autenticación (login, logout, sin_permiso).
- `config/` Configuración de autenticación y conexión a MongoDB.
- `models/` Clases de acceso a datos para cada colección (CRUD, agregaciones, actualizaciones atómicas).
- `views/` Vistas PHP por módulo (productos, clientes, ventas, reportes).
- `public/` Recursos estáticos (CSS/JS).
- `mongodb/` Scripts utilitarios para BD (ej. `init_data.php`).
- `vendor/` Dependencias de Composer.

## Conexión a base de datos

Archivo: `config/conexion.php`

```php
$this->host = "mongodb://localhost:27017";
$this->db_name = "inventario_tienda";
// $this->client = new MongoDB\Client($this->host);
// $this->database = $this->client->selectDatabase($this->db_name);
```

Si cambias host/puerto/nombre, actualiza esas constantes y vuelve a ejecutar el seed si lo necesitas.

## Autenticación y permisos

- Inicio de sesión obligatorio (sesiones PHP).
- Roles: `admin` y `vendedor`.
- Reglas de permisos centralizadas en `models/Usuario::tienePermiso()` y helpers en `config/auth.php`.
- Las vistas llaman a `requiereAutenticacion()`/`requierePermiso()` para proteger el acceso.

## Módulos principales

- Productos: CRUD, búsqueda, control de stock, alertas de stock bajo.
- Clientes: CRUD, búsquedas por nombre/identificación.
- Ventas: creación de facturas con detalles embebidos y actualización de stock.
- Reportes: ventas por fechas (con estadísticas) y stock bajo mínimo.

## Datos de ejemplo e índices

Ejecuta el script de inicialización para crear colecciones, datos de demo e índices recomendados:

```powershell
php mongodb/init_data.php
```

Credenciales incluidas:

- Admin: usuario `admin` / contraseña `admin`
- Vendedor: usuario `vendedor` / contraseña `vendedor`

## Ejecución local

1) Instala dependencias con Composer si hace falta.
2) Asegúrate de que MongoDB esté corriendo en tu máquina.
3) Arranca Apache desde XAMPP.
4) Abre `http://localhost/Segundo_Proyecto/index.php`.

## Notas de calidad

- Sanitización básica con `htmlspecialchars(strip_tags())` en entradas de usuario.
- Uso de `MongoDB\BSON\ObjectId` y `UTCDateTime` para tipos robustos.
- Agregaciones y `$lookup` para enriquecer datos en vistas/reportes.
