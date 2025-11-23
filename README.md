# 🏪 Sistema de Inventario para Tienda de Ropa

Sistema web completo para administrar el inventario y las ventas de una tienda de ropa, desarrollado en **PHP 8.2** con **MongoDB 7** como base de datos principal.

Este proyecto nació originalmente con **MySQL + PDO** y fue migrado a **MongoDB**. En esta versión toda la lógica de negocio está adaptada a una base de datos NoSQL, manteniendo el mismo alcance funcional.

> Si quieres ver detalles técnicos de la base de datos y agregaciones, revisa `DOCUMENTACION_MONGODB.md`.
> Si quieres entender las diferencias entre la versión MySQL y la versión MongoDB, revisa `COMPARACION_MONGODB_MYSQL.md`.

---

## 📊 Información General



**Backend:** PHP 8.2.12  

**Base de datos:** MongoDB 7.0+ (instancia local, sin replica set)

**Driver PHP:** mongodb/mongodb 1.19.1  

**Servidor web:** Apache (XAMPP en Windows)

**Frontend:** Bootstrap 5.3  

**País objetivo:** Ecuador 🇪🇨  

**Moneda:** USD ($)  

**IVA estándar:** 15%  

**Versión actual:** 3.0 (MongoDB, con autenticación y permisos)

---

## ✨ Módulos y Funcionalidades



### 🔐 Sistema de Autenticación**Versión**: 2.0 COMPLETA  **Base de Datos**: MySQL 8.0  ## Ecuador - USD ($) - IVA 15%

- Login obligatorio con control de sesiones PHP

- **Rol Admin**: Acceso total a todos los módulos**Fecha**: Octubre 2025

- **Rol Vendedor**: Acceso limitado (crear productos, clientes y ventas)

- Protección por permisos en cada vista**Backend**: PHP 8.2 con PDO  

- Cierre de sesión seguro

---

### 📦 Gestión de Inventario

- CRUD completo de productos (marca, precio USD, IVA 15%, stock)**Frontend**: Bootstrap 5.3  **Versión**: 2.0 COMPLETA  

- CRUD completo de clientes (identificación Ecuador: cédula/RUC/pasaporte)

- Categorías y proveedores## 📋 Descripción

- Control de stock mínimo con alertas visuales

**Fecha**: Octubre 2025

### 🛒 Sistema de Ventas

- Generación de ventas con múltiples productosSistema web desarrollado en PHP puro y MySQL para gestionar el inventario de una tienda de ropa. Cumple con el requerimiento académico de **2 pantallas de ingreso + 2 de actualización + 2 de reportes**.

- Transacciones ACID multi-documento

- Cálculo automático de IVA 15%**Base de Datos**: MySQL 8.0  Sistema web desarrollado en PHP puro y MySQL para gestionar el inventario de una tienda de ropa. Cumple con el requerimiento académico de **2 pantallas de ingreso + 2 de actualización + 2 de reportes**.

- Métodos de pago locales (efectivo, tarjeta, transferencia)

- Actualización automática de inventario---



### 📊 Reportes---

- Stock bajo mínimo (con Aggregation Framework)

- Ventas por fechas con estadísticas## ✅ Características Principales

- Detalles expandibles de cada factura

**Backend**: PHP 8.x con PDO  

### 🇪🇨 Adaptado para Ecuador

- 24 provincias ecuatorianas### 📥 Pantallas de Ingreso (2)

- Tipos de identificación: Cédula (10 dígitos), RUC (13 dígitos), Pasaporte

- IVA 15% (estándar Ecuador)1. **Crear Producto** - Registro de productos con código, nombre, marca, precio USD, IVA 15%, stock## 📋 CARACTERÍSTICAS PRINCIPALES

- Métodos de pago locales

2. **Crear Cliente** - Registro de clientes con identificación Ecuador (cédula/RUC/pasaporte), provincia

---

**Frontend**: Bootstrap 5.3**Versión**: 2.0 COMPLETA  

## 🚀 Instalación Rápida

### ✏️ Pantallas de Actualización (2)

### ✅ Requisitos Previos

- **XAMPP** instalado (Apache + PHP 8.2)3. **Editar Producto** - Modificación y eliminación de productos### ✅ Sistema de Autenticación y Roles

- **MongoDB 7.0+** instalado y corriendo

- **Composer** instalado4. **Editar Cliente** - Modificación y eliminación de clientes

- **Navegador web** moderno (Chrome, Firefox, Edge)

- 🔐 **Login obligatorio** con control de sesiones PHP

### 📦 Pasos de Instalación

### 📊 Pantallas de Reportes (2)

#### 1️⃣ Instalar MongoDB

Sigue las instrucciones detalladas en: **[INSTALACION_MONGODB.md](INSTALACION_MONGODB.md)**5. **Stock Bajo Mínimo** - Usa **VISTA SQL** para productos críticos- 👨‍💼 **Rol Admin**: Acceso total a todos los módulos



#### 2️⃣ Copiar el Proyecto6. **Ventas por Fechas** - Usa **STORED PROCEDURE** con estadísticas

```bash

# Copia la carpeta del proyecto a:- 🛒 **Rol Vendedor**: Acceso limitado (crear productos, clientes y ventas)---**Fecha**: Octubre 2025  ## 📋 Características Principales

C:\xampp\htdocs\Segundo_Proyecto\

```### 🗄️ Base de Datos Avanzada



#### 3️⃣ Instalar Dependencias- ✅ **8 Tablas normalizadas** (3FN): categorias, proveedores, productos, movimientos_inventario, clientes, facturas_venta, detalle_factura, usuarios- 🛡️ **Protección por permisos**: Cada vista verifica autenticación

```bash

cd C:\xampp\htdocs\Segundo_Proyecto- ✅ **3 Vistas SQL**: vista_productos_stock, vista_ventas_detalladas, vista_movimientos_inventario

composer install

```- ✅ **1 Stored Procedure**: sp_reporte_ventas_periodo (retorna 2 conjuntos de resultados)- 🚪 **Cierre de sesión** seguro con destrucción de sesiones



#### 4️⃣ Inicializar Base de Datos- ✅ **1 Trigger**: trg_restock_automatico (alerta automática de re-stock AFTER UPDATE)

```bash

php mongodb/init_data.php- ✅ **Transacciones SQL**: Control ACID en operaciones críticas- ⚠️ **Página de acceso denegado** cuando no hay permisos

```

- ✅ **6 Foreign Keys**: Con políticas ON DELETE (SET NULL, CASCADE, RESTRICT)

Este script creará:

- ✅ 5 categorías## 📋 CARACTERÍSTICAS PRINCIPALES**Base de Datos**: MySQL 8.0  

- ✅ 3 proveedores

- ✅ 8 productos (incluyendo items con stock bajo)### 🇪🇨 Adaptado para Ecuador

- ✅ 3 clientes

- ✅ 2 usuarios (admin/vendedor)- 💵 **Moneda**: Dólares estadounidenses (USD $)### ✅ 6 Pantallas Funcionales (Requerimiento Académico)

- ✅ 17 índices optimizados

- 🧾 **IVA**: 15% (estándar Ecuador)

#### 5️⃣ Iniciar Servidor

```bash- 🆔 **Identificación**: Cédula (10 dígitos), RUC (13 dígitos), Pasaporte- ✅ **2 Pantallas de Ingreso**: Crear productos y clientes

# Inicia Apache en XAMPP

# Accede a: http://localhost/Segundo_Proyecto/- 🗺️ **Provincias**: 24 provincias ecuatorianas

```

- 💳 **Métodos de Pago**: Efectivo, Tarjeta Débito, Tarjeta Crédito, Transferencia Bancaria- ✅ **2 Pantallas de Actualización**: Editar productos y clientes (con eliminación)

**Se redirigirá automáticamente al login** 🔐



---

---- ✅ **2 Pantallas de Reportes**: Stock bajo mínimo y ventas por fechas### ✅ Adaptado para Ecuador**Backend**: PHP 8.x con PDO  - ✅ **2 Pantallas de Ingreso**: Crear productos y clientes

## 🔑 Credenciales de Acceso



### Usuarios del Sistema

## 🚀 Instalación Rápida

| Usuario | Contraseña | Rol | Permisos |

|---------|-----------|-----|----------|

| `admin` | `admin` | Administrador | ✅ Acceso completo (todos los módulos) |

| `vendedor` | `vendedor` | Vendedor | ⚠️ Acceso limitado (crear productos/clientes/ventas) |### ✅ Requisitos Previos### ✅ Base de Datos Avanzada- 💵 Moneda: Dólares USD ($)



### Tabla de Permisos por Rol- **XAMPP** instalado (Apache + MySQL + PHP 8.2)



| Módulo | Admin | Vendedor |- **Navegador web** moderno (Chrome, Firefox, Edge)- 📊 **8 Tablas normalizadas** (3FN)

|--------|-------|----------|

| 🆕 Crear Producto | ✅ | ✅ |- **10 minutos** de tu tiempo

| ✏️ Editar Producto | ✅ | ❌ |

| 👤 Crear Cliente | ✅ | ✅ |- 👁️ **3 Vistas SQL** para consultas optimizadas

| ✏️ Editar Cliente | ✅ | ❌ |

| 🛒 Generar Venta | ✅ | ✅ |### 📦 Pasos de Instalación

| 📊 Reporte Ventas | ✅ | ❌ |

| ⚠️ Reporte Stock Mínimo | ✅ | ❌ |- ⚙️ **1 Stored Procedure** para reportes complejos



---#### 1️⃣ Iniciar XAMPP



## 📂 Estructura del Proyecto```bash- 🔔 **1 Trigger** para alertas automáticas de re-stock



```# Abre XAMPP Control Panel

Segundo_Proyecto/

│- Start Apache- 🔒 **Transacciones SQL** con control ACID

├── 📁 auth/                           # Autenticación

│   ├── login.php                      # Inicio de sesión- Start MySQL

│   ├── logout.php                     # Cerrar sesión

│   └── sin_permiso.php                # Acceso denegado```- 🗺️ 24 provincias ecuatorianas- ✅ **2 Pantallas de Reportes**: Stock bajo mínimo y ventas por fechas

│

├── 📁 config/                         # Configuración

│   ├── auth.php                       # Funciones de autenticación

│   └── conexion.php                   # Conexión MongoDB Client#### 2️⃣ Copiar el Proyecto### ✅ Adaptado 100% para Ecuador

│

├── 📁 models/                         # Modelos (Lógica de negocio)```bash

│   ├── Usuario.php                    # Gestión de usuarios y permisos

│   ├── Producto.php                   # Gestión de productos# Copia la carpeta del proyecto a:- 💵 **Moneda**: Dólares estadounidenses (USD $)- 💳 Métodos de pago locales

│   ├── Cliente.php                    # Gestión de clientes

│   ├── FacturaVenta.php               # Gestión de ventas (con transacciones)C:\xampp\htdocs\Proyecto_PHP\

│   ├── Categoria.php                  # Categorías

│   ├── Proveedor.php                  # Proveedores```- 🧾 **IVA**: 15% (estándar Ecuador)

│   └── MovimientoInventario.php       # Movimientos de stock

│

├── 📁 views/                          # Vistas (Interfaz)

│   ├── productos/La estructura debe quedar:- 🆔 **Identificación**: Cédula (10 dígitos), RUC (13 dígitos), Pasaporte---- ✅ Base de datos normalizada (3FN) con 8 tablas

│   │   ├── crear.php                  # [Admin + Vendedor]

│   │   └── editar.php                 # [Solo Admin]```

│   ├── clientes/

│   │   ├── crear.php                  # [Admin + Vendedor]C:\xampp\htdocs\Proyecto_PHP\index.php- 🗺️ **Provincias**: 24 provincias ecuatorianas

│   │   └── editar.php                 # [Solo Admin]

│   ├── ventas/C:\xampp\htdocs\Proyecto_PHP\config\conexion.php

│   │   └── generar.php                # [Admin + Vendedor]

│   └── reportes/C:\xampp\htdocs\Proyecto_PHP\models\- 💳 **Métodos de Pago**: Efectivo, Tarjeta Débito/Crédito, Transferencia, Cheque### ✅ Funcionalidades

│       ├── ventas.php                 # [Solo Admin]

│       └── stock_minimo.php           # [Solo Admin]C:\xampp\htdocs\Proyecto_PHP\views\

│

├── 📁 public/                         # Recursos públicosC:\xampp\htdocs\Proyecto_PHP\sql\inventario_tienda_COMPLETO.sql

│   ├── css/

│   │   └── style.css                  # Estilos personalizados```

│   └── js/

│       └── main.js                    # JavaScript---- 📦 Gestión de productos (con marca e IVA)- ✅ **Vistas SQL (2)**: Consultas complejas simplificadas

│

├── 📁 mongodb/                        # Scripts MongoDB#### 3️⃣ Crear Base de Datos

│   └── init_data.php                  # Script de inicialización

│1. Abre tu navegador: `http://localhost/phpmyadmin`

├── INDEX.PHP                          # Dashboard principal

│2. Clic en **"Nuevo"** (panel izquierdo)

└── 📚 DOCUMENTACIÓN

    ├── README.md                      # ⭐ Este archivo3. Nombre: `inventario_tienda`## 👥 USUARIOS DEL SISTEMA- 👥 Gestión de clientes (con datos Ecuador)

    ├── INSTALACION_MONGODB.md         # Guía de instalación de MongoDB

    ├── DOCUMENTACION_MONGODB.md       # Documentación técnica completa4. Cotejamiento: `utf8mb4_unicode_ci`

    └── MIGRACION_COMPLETA.md          # Resumen de conversión MySQL→MongoDB

```5. Clic en **"Crear"**



---



## 🗄️ Base de Datos MongoDB#### 4️⃣ Importar SQL### 🔑 Credenciales de Acceso- 🛒 Generación de ventas## 📋 CARACTERÍSTICAS PRINCIPALES- ✅ **Stored Procedures (1)**: Reporte de ventas optimizado



### 📊 Colecciones (7)1. Selecciona base de datos `inventario_tienda` (panel izquierdo)



1. **categorias** - Categorías de productos2. Ve a pestaña **"Importar"**

2. **proveedores** - Proveedores con información Ecuador

3. **productos** - Inventario con código único, marca, precio USD, IVA 15%3. Clic en **"Seleccionar archivo"**

4. **clientes** - Clientes con identificación Ecuador

5. **usuarios** - Usuarios del sistema con roles y permisos4. Navega hasta: `C:\xampp\htdocs\Proyecto_PHP\sql\inventario_tienda_COMPLETO.sql`| Usuario | Contraseña | Rol | Permisos |- 📊 Reportes avanzados SQL

6. **movimientos_inventario** - Auditoría de movimientos de stock

7. **facturas_venta** - Facturas con detalles embebidos (sin colección separada)5. Clic en **"Continuar"**



### ✨ Características Técnicas de MongoDB6. Espera mensaje: ✅ **"Importación finalizada correctamente"**|---------|-----------|-----|----------|



#### Documentos Embebidos

```javascript

// Factura con detalles embebidos (no colección separada)#### 5️⃣ Verificar Importación| `admin` | `admin` | Administrador | ✅ Acceso completo (7 módulos) |- 🔔 Alertas automáticas (Trigger)- ✅ **Transacciones SQL**: Control ACID en operaciones críticas

{

  "_id": ObjectId("..."),En phpMyAdmin, deberías ver **8 tablas**:

  "numero_factura": "FAC-20250118153045",

  "cliente_id": ObjectId("..."),- categorias| `vendedor1` | `vendedor` | Vendedor | ⚠️ Acceso limitado (3 módulos) |

  "detalles": [  // Array embebido

    {- proveedores

      "producto_id": ObjectId("..."),

      "producto_nombre": "Camiseta Adidas",- productos- 🗑️ Eliminación con validaciones

      "cantidad": 2,

      "precio_unitario": 25.50,- movimientos_inventario

      "subtotal": 51.00,

      "iva_porcentaje": 15.00,- clientes### 📊 Tabla de Permisos por Rol

      "iva_valor": 7.65,

      "total": 58.65- facturas_venta

    }

  ],- detalle_factura### ✅ Adaptado 100% para Ecuador- ✅ Seguridad con PDO y Prepared Statements

  "total": 58.65

}- usuarios

```

| Módulo | Admin | Vendedor |

#### Aggregation Framework (Reemplaza SQL JOINs)

```javascript#### 6️⃣ Acceder al Sistema

// Productos con categoría y proveedor

db.productos.aggregate([Abre tu navegador y ve a:|--------|-------|----------|---

  {

    $lookup: {```

      from: 'categorias',

      localField: 'categoria_id',http://localhost/Proyecto_PHP/index.php| 🆕 Crear Producto | ✅ | ✅ |

      foreignField: '_id',

      as: 'categoria'```

    }

  },| ✏️ Editar Producto | ✅ | ❌ |- 💵 **Moneda**: Dólares estadounidenses (USD $)- ✅ Interfaz responsive con Bootstrap 5

  {

    $lookup: {**¡Listo!** Deberías ver la página principal con las 6 pantallas del sistema.

      from: 'proveedores',

      localField: 'proveedor_id',| 👤 Crear Cliente | ✅ | ✅ |

      foreignField: '_id',

      as: 'proveedor'---

    }

  }| ✏️ Editar Cliente | ✅ | ❌ |## 🗄️ BASE DE DATOS

])

```## 📂 Estructura del Proyecto



#### Transacciones ACID Multi-documento| 🛒 Generar Venta | ✅ | ✅ |

```php

// En FacturaVenta::crearVenta()```

$session = $client->startSession();

$session->startTransaction();Proyecto_PHP/| 📊 Reporte Ventas | ✅ | ❌ |- 🧾 **IVA**: 15% (estándar Ecuador)- ✅ Gestión de múltiples teléfonos por cliente



try {│

    // 1. Insertar factura

    $collection->insertOne($factura, ['session' => $session]);├── sql/| ⚠️ Reporte Stock Mínimo | ✅ | ❌ |

    

    // 2. Actualizar stock│   └── inventario_tienda_COMPLETO.sql  ⭐ Archivo SQL único

    $productos->updateOne($filter, $update, ['session' => $session]);

    │### Estructura

    // 3. Registrar movimiento

    $movimientos->insertOne($movimiento, ['session' => $session]);├── config/

    

    $session->commitTransaction();│   └── conexion.php                     Conexión PDO a MySQL- **8 Tablas**: categorias, proveedores, productos, movimientos_inventario, clientes, facturas_venta, detalle_factura, usuarios

} catch (Exception $e) {

    $session->abortTransaction();│

}

```├── models/- **3 Vistas SQL**: vista_productos_stock, vista_ventas_detalladas, vista_movimientos_inventario



#### Índices Optimizados (17 índices)│   ├── Cliente.php                      (con campos Ecuador)

- Búsquedas por nombre (text search)

- Filtros por fecha (UTCDateTime)│   ├── Producto.php                     (con marca e IVA)### ✅ Requisitos Previos

- Queries compuestas (usuario+contraseña)

- Índices únicos (numero_factura, codigo)│   ├── FacturaVenta.php                 (con transacciones)



---│   ├── Categoria.php- **XAMPP** instalado (Apache + MySQL + PHP 8.2)- **1 Stored Procedure**: sp_reporte_ventas_fechas- 🗺️ **Provincias**: 24 provincias ecuatorianas## 🛠️ Tecnologías Utilizadas



## 🎨 Características de Interfaz│   ├── Proveedor.php



- ✅ **Diseño Responsive**: Bootstrap 5.3│   └── MovimientoInventario.php- **Navegador web** moderno (Chrome, Firefox, Edge)

- ✅ **Iconos**: Bootstrap Icons

- ✅ **Efectos Visuales**: Hover, animaciones│

- ✅ **Confirmaciones**: JavaScript para acciones críticas

- ✅ **Alertas**: Mensajes de éxito/error├── views/- **10 minutos** de tu tiempo- **1 Trigger**: tr_restock_producto (alerta automática)

- ✅ **Tablas**: Diseño moderno y legible

│   ├── productos/

---

│   │   ├── crear.php                    ✅ INGRESO: Crear producto

## 🔒 Seguridad

│   │   └── editar.php                   ✅ ACTUALIZACIÓN: Editar producto

- ✅ **PDO Prepared Statements** → **MongoDB Parameterized Queries**

- ✅ **Sanitización**: `htmlspecialchars()` en salidas│   │### 📦 Pasos de Instalación- **Normalización**: 3FN- 💳 **Métodos de Pago**: Efectivo, Tarjeta Débito, Tarjeta Crédito, Transferencia Bancaria, Depósito Bancario

- ✅ **Validación**: Datos en servidor y cliente

- ✅ **Transacciones**: Control ACID multi-documento│   ├── clientes/

- ✅ **ObjectId**: Prevención de inyección con tipado fuerte

- ✅ **Sesiones PHP**: Manejo seguro de autenticación│   │   ├── crear.php                    ✅ INGRESO: Crear cliente



---│   │   └── editar.php                   ✅ ACTUALIZACIÓN: Editar cliente



## 🧪 Datos de Ejemplo│   │#### 1️⃣ Iniciar XAMPP- **Charset**: UTF-8 (utf8mb4)



El script `mongodb/init_data.php` incluye:│   └── reportes/



### Categorías (5)│       ├── stock_minimo.php             ✅ REPORTE: Stock bajo mínimo (VISTA)```bash

- Camisas, Pantalones, Vestidos, Zapatos, Accesorios

│       └── ventas.php                   ✅ REPORTE: Ventas por fechas (SP)

### Proveedores (3)

- Textiles del Pacífico (RUC Ecuador)│# Abre XAMPP Control Panel- **Backend**: PHP 8.2 (puro, sin frameworks)

- Importadora Andina

- Calzados del Sur├── public/



### Productos (8)│   ├── css/- Start Apache

- Camiseta Polo (Stock: 50)

- Jean Clásico (Stock: 30)│   │   └── style.css

- **Vestido de Noche (Stock: 3)** ⚠️ Stock bajo

- **Zapatos Deportivos (Stock: 8)** ⚠️ Stock bajo│   └── js/- Start MySQL---

- Blusa Casual (Stock: 25)

- Pantalón Formal (Stock: 40)│       └── main.js

- Cinturón de Cuero (Stock: 15)

- Zapatos Formales (Stock: 20)│```



### Clientes (3)├── index.php                            ⭐ Página principal

- María García (Quito, Pichincha)

- Juan Pérez (Guayaquil, Guayas)│### ✅ Funcionalidades Implementadas- **Base de Datos**: MySQL

- Ana López (Cuenca, Azuay)

├── README.md                            📖 Este archivo

### Usuarios (2)

- admin / admin (Administrador)└── DOCUMENTACION_SQL.md                 📖 Documentación técnica BD#### 2️⃣ Copiar el Proyecto

- vendedor / vendedor (Vendedor)

```

---

```bash## 🖥️ PANTALLAS DEL SISTEMA

## 🐛 Solución de Problemas

---

### ❌ Error: "Class 'MongoDB\Client' not found"

**Causa**: La librería mongodb/mongodb no está instalada# Copia la carpeta del proyecto a:



**Solución**:## 🗄️ Base de Datos

```bash

cd C:\xampp\htdocs\Segundo_ProyectoC:\xampp\htdocs\Proyecto_PHP\- 📦 Gestión completa de productos (con marca e IVA)- **Frontend**: HTML5, CSS3, Bootstrap 5, JavaScript

composer install

```### 📊 Estructura de Tablas (8)



### ❌ Error: "Connection failed"```

**Causa**: MongoDB no está corriendo

1. **categorias** - Categorías de productos

**Solución**:

```bash2. **proveedores** - Proveedores con RUC y datos Ecuador### Ingreso de Datos (2)

# Windows

net start MongoDB3. **productos** - Inventario con código único, marca, precio USD, IVA 15%



# O inicia desde MongoDB Compass4. **movimientos_inventario** - Auditoría de movimientos (entrada/salida/ajuste)#### 3️⃣ Crear Base de Datos

# O ejecuta mongod.exe manualmente

```5. **clientes** - Clientes con identificación Ecuador (cédula/RUC/pasaporte)



### ❌ Error: "Transaction number does not match"6. **facturas_venta** - Cabecera de facturas con totales1. Abre tu navegador: `http://localhost/phpmyadmin`1. **Crear Producto** - Con marca e IVA- 👥 Gestión completa de clientes (con datos Ecuador)- **Servidor Local**: XAMPP

**Causa**: MongoDB no está configurado como Replica Set

7. **detalle_factura** - Líneas de productos vendidos con IVA

**Solución**: Consulta **[INSTALACION_MONGODB.md](INSTALACION_MONGODB.md)** sección "Configurar Replica Set"

8. **usuarios** - Usuarios del sistema (entidad aislada sin FK)2. Clic en **"Nuevo"**

### ❌ Productos no cargan en select

**Causa**: Código usa patrones MySQL (`fetch()`)



**Solución**: Ya corregido, usa `foreach($productos as $prod)`### 👁️ Vistas SQL (3)3. Nombre: `inventario_tienda`2. **Crear Cliente** - Con identificación Ecuador



---



## 📞 URLs del Sistema1. **vista_productos_stock** - Productos con estado de stock (Sin stock / Stock bajo / Stock normal)4. Cotejamiento: `utf8mb4_unicode_ci`



- **Login**: `http://localhost/Segundo_Proyecto/auth/login.php`2. **vista_ventas_detalladas** - Resumen de ventas con información completa de clientes

- **Dashboard**: `http://localhost/Segundo_Proyecto/index.php`

- **Sistema**: `http://localhost/Segundo_Proyecto/` (redirige al login)3. **vista_movimientos_inventario** - Auditoría de movimientos con información del producto5. Clic en **"Crear"**- 🛒 Generación de ventas con múltiples productos- **Arquitectura**: MVC simplificado



### Herramientas

- **MongoDB Compass**: Interfaz gráfica para MongoDB

- **phpMyAdmin**: Ya no se usa (proyecto 100% MongoDB)### ⚙️ Stored Procedure (1)



---



## 📚 Documentación Adicional**sp_reporte_ventas_periodo(fecha_inicio, fecha_fin)**#### 4️⃣ Importar SQL### Actualización (2)



| Archivo | Descripción |- Retorna 2 conjuntos de resultados:

|---------|-------------|

| `INSTALACION_MONGODB.md` | Guía completa de instalación de MongoDB |  - Resultado 1: Lista detallada de ventas del período1. Selecciona base de datos `inventario_tienda`

| `DOCUMENTACION_MONGODB.md` | Documentación técnica: schemas, agregaciones, índices |

| `MIGRACION_COMPLETA.md` | Resumen de conversión MySQL→MongoDB |  - Resultado 2: Estadísticas agregadas (total facturas, subtotal, IVA, total general)



---2. Ve a pestaña **"Importar"**



## 🏆 Cumplimiento de Requisitos### 🔔 Trigger (1)



| Requisito | Estado | Implementación |3. Selecciona archivo: `sql/inventario_tienda_COMPLETO.sql`

|-----------|--------|----------------|

| 2 pantallas ingreso | ✅ 100% | productos/crear.php, clientes/crear.php |**trg_restock_automatico**

| 2 pantallas actualización | ✅ 100% | productos/editar.php, clientes/editar.php |

| 2 reportes | ✅ 100% | stock_minimo.php, ventas.php |- Se activa AFTER UPDATE cuando `stock_actual <= stock_minimo`4. Clic en **"Continuar"**

| Base de datos NoSQL | ✅ 100% | MongoDB 7.0+ |

| Aggregation Framework | ✅ 100% | Reemplaza SQL JOINs |- Registra movimiento de entrada automático en `movimientos_inventario`

| Transacciones | ✅ 100% | ACID multi-documento |

| Documentos embebidos | ✅ 100% | Detalles en facturas |- Usuario: 'SISTEMA'5. Espera mensaje: ✅ "Importación finalizada correctamente"

| Índices | ✅ 100% | 17 índices optimizados |

| Sistema de autenticación | ✅ 100% | Con roles y permisos |- Reabastece con (stock_minimo × 2) unidades



---- 🔔 Sistema de alertas automáticas (Trigger de re-stock)



## 🚀 Estado del Proyecto### 🔒 Características Avanzadas



### ✅ SISTEMA 100% MONGODB FUNCIONAL#### 5️⃣ Acceder al Sistema



- ✅ Base de datos MongoDB con 7 colecciones- ✅ Normalización 3FN

- ✅ Todos los modelos adaptados a MongoDB

- ✅ Todas las vistas actualizadas- ✅ 6 Foreign Keys con integridad referencial```### Reportes (2)

- ✅ Aggregation Framework para consultas complejas

- ✅ Transacciones ACID implementadas- ✅ Índices optimizados

- ✅ Documentos embebidos (facturas)

- ✅ 17 índices optimizados- ✅ Charset UTF-8 (utf8mb4_unicode_ci)http://localhost/Proyecto_PHP/

- ✅ Sistema de autenticación completo

- ✅ Interfaz responsive con Bootstrap 5- ✅ Transacciones ACID en operaciones críticas

- ✅ Adaptado 100% para Ecuador

- ✅ Documentación completa- ✅ Funciones de agregación: SUM(), AVG(), COUNT(), MIN(), MAX()```5. **Stock Bajo Mínimo** - Usa VISTA SQL- 🗑️ Botones de eliminación con validaciones## 📁 Estructura del Proyecto

- ✅ **Listo para producción**



---

---**Se redirigirá automáticamente al login** 🔐

## 📄 Licencia



Este es un proyecto académico desarrollado con fines educativos.

## 🎯 Las 6 Pantallas Obligatorias6. **Ventas por Fechas** - Usa STORED PROCEDURE

---



## 👨‍💻 Información del Proyecto

### 📥 Ingreso (2 pantallas)---

- **Tipo**: Sistema de Inventario con MongoDB

- **Base de Datos**: MongoDB 7.0+ (NoSQL)

- **País**: Ecuador 🇪🇨

- **Fecha**: Noviembre 20251. **Crear Producto** (`views/productos/crear.php`)

- **Versión**: 1.0 MongoDB

   - Formulario para registrar nuevos productos

---

   - Campos: Código, Nombre, Marca, Descripción, Precio USD, IVA 15%, Stock Inicial, Stock Mínimo## 📂 ESTRUCTURA DEL PROYECTO

**¡Sistema listo para usar! 🚀**  

**Desarrollado con ❤️ para Ecuador**     - Selección de categoría y proveedor

**100% MongoDB - NoSQL**

### Extra

2. **Crear Cliente** (`views/clientes/crear.php`)

   - Formulario para registrar nuevos clientes```

   - Campos: Tipo de Identificación (Cédula/RUC/Pasaporte), Número, Nombres, Dirección, Correo

   - Selección de provincia ecuatorianaProyecto_PHP/7. **Generar Venta** - Con métodos de pago Ecuador---```



### ✏️ Actualización (2 pantallas)├── 📁 auth/                           ⭐ AUTENTICACIÓN



3. **Editar Producto** (`views/productos/editar.php`)│   ├── login.php                      # Inicio de sesión

   - Selector integrado de productos

   - Modificación de todos los campos│   ├── logout.php                     # Cerrar sesión

   - **Botón Eliminar** con validación

│   └── sin_permiso.php                # Acceso denegado---Proyecto_PHP/

4. **Editar Cliente** (`views/clientes/editar.php`)

   - Selector integrado de clientes│

   - Modificación de todos los campos
﻿# Sistema de Inventario – Tienda de Ropa (PHP + MongoDB)

Aplicación web para gestionar productos, clientes, ventas y reportes de una tienda de ropa. El backend está construido en PHP con la librería oficial de MongoDB. Incluye autenticación por roles (admin y vendedor), reportes y paneles con Bootstrap 5.

## Requisitos

- Windows con XAMPP (Apache + PHP)
- PHP 8.0+ con la extensión mongodb habilitada
- Composer 2+
- MongoDB Community Server ejecutándose en localhost:27017

## Puesta en marcha rápida (Windows)

1) Coloca el proyecto en `C:\xampp\htdocs\Segundo_Proyecto`.
2) Instala dependencias PHP (si fuera necesario):

```powershell
composer install
```

3) Inicia servicios: abre XAMPP y arranca Apache. Asegúrate de que MongoDB esté corriendo.

4) Inicializa la base de datos con datos de ejemplo e índices:

```powershell
php mongodb/init_data.php
```

Deberías ver un resumen con colecciones, índices y credenciales.

5) Abre en el navegador:

- http://localhost/Segundo_Proyecto/index.php

## Accesos de prueba

- Admin: usuario `admin` / contraseña `admin`
- Vendedor: usuario `vendedor` / contraseña `vendedor`

## Estructura del proyecto

- `config/` Configuración de autenticación y conexión a MongoDB.
- `models/` Lógica de acceso a datos por entidad (colecciones MongoDB).
- `views/` Páginas PHP (crear/editar productos y clientes, generar ventas, reportes).
- `public/` Assets estáticos (CSS/JS).
- `mongodb/` Scripts de inicialización y utilidades para la base de datos.
- `vendor/` Dependencias instaladas por Composer.

## Documentación

- Guía general: `docs/general.md`
- Guía de MongoDB (modelos, índices, ejemplos): `docs/mongodb.md`
- Comparativa MySQL vs MongoDB: `docs/mysql-vs-mongodb.md`

## Tecnologías

- PHP 8 + Apache (XAMPP)
- MongoDB PHP Library (`mongodb/mongodb`)
- Bootstrap 5

## Notas

Si cambias el puerto o el host de MongoDB, ajusta `config/conexion.php`:

```php
$this->host = "mongodb://localhost:27017";
$this->db_name = "inventario_tienda";
```

Para regenerar datos de ejemplo, vuelve a ejecutar:

```powershell
php mongodb/init_data.php
```


Aplicación web para gestionar productos, clientes, ventas y reportes de una tienda de ropa. El backend está construido en PHP con la librería oficial de MongoDB. Incluye autenticación por roles (admin y vendedor), reportes y paneles con Bootstrap 5.

## Requisitos

- Windows con XAMPP (Apache + PHP)
- PHP 8.0+ con la extensión mongodb habilitada
- Composer 2+
- MongoDB Community Server ejecutándose en localhost:27017

## Puesta en marcha rápida (Windows)

1) Coloca el proyecto en `C:\\xampp\\htdocs\\Segundo_Proyecto`.
2) Instala dependencias PHP (si fuera necesario):

```powershell
composer install
```

3) Inicia servicios: abre XAMPP y arranca Apache. Asegúrate de que MongoDB esté corriendo.

4) Inicializa la base de datos con datos de ejemplo e índices:

```powershell
php mongodb/init_data.php
```

Deberías ver un resumen con colecciones, índices y credenciales.

5) Abre en el navegador:

- http://localhost/Segundo_Proyecto/index.php

## Accesos de prueba

- Admin: usuario `admin` / contraseña `admin`
- Vendedor: usuario `vendedor` / contraseña `vendedor`

## Estructura del proyecto

- `config/` Configuración de autenticación y conexión a MongoDB.
- `models/` Lógica de acceso a datos por entidad (colecciones MongoDB).
- `views/` Páginas PHP (crear/editar productos y clientes, generar ventas, reportes).
- `public/` Assets estáticos (CSS/JS).
- `mongodb/` Scripts de inicialización y utilidades para la base de datos.
- `vendor/` Dependencias instaladas por Composer.

## Documentación

- Guía general: `docs/general.md`
- Guía de MongoDB (modelos, índices, ejemplos): `docs/mongodb.md`
- Comparativa MySQL vs MongoDB: `docs/mysql-vs-mongodb.md`

## Tecnologías

- PHP 8 + Apache (XAMPP)
- MongoDB PHP Library (`mongodb/mongodb`)
- Bootstrap 5

## Notas

Si cambias el puerto o el host de MongoDB, ajusta `config/conexion.php`:

```php
$this->host = "mongodb://localhost:27017";
$this->db_name = "inventario_tienda";
```

Para regenerar datos de ejemplo, vuelve a ejecutar:

```powershell
php mongodb/init_data.php
```



---8. **usuarios** - Usuarios del sistema con roles (entidad aislada sin FK)- `vista_stock_bajo` - Productos críticos



## 📄 Licencia



Este es un proyecto académico desarrollado con fines educativos.### 👁️ Vistas SQL (3)



---- **`vista_productos_stock`** - Productos con su estado de stock (Sin stock / Stock bajo / Stock normal)



## 👨‍💻 Información del Proyecto- **`vista_ventas_detalladas`** - Resumen de ventas con información completa de clientes



- **Tipo**: Proyecto Académico - Base de Datos- **`vista_movimientos_inventario`** - Auditoría de movimientos con información del producto

- **Requerimiento**: 2+2+2 pantallas (ingreso, actualización, reportes)

- **País**: Ecuador 🇪🇨

- **Fecha**: Octubre 2025

- **Versión**: 2.0 COMPLETA### ⚙️ Stored Procedures (1)



---- **`sp_reporte_ventas_periodo`** - Reporte de ventas por rango de fechas con 2 resultados:

  - Resultado 1: Lista detallada de ventas del período

**¡Sistema listo para usar! 🚀**  - Resultado 2: Estadísticas agregadas (total facturas, subtotal, IVA, total general)### Ingreso de Datos (2 pantallas)```



**Desarrollado con ❤️ para Ecuador**  ### 🔔 Triggers (1)

**Versión 2.0 - Octubre 2025**

- **`trg_restock_automatico`** - Se activa AFTER UPDATE cuando `stock_actual <= stock_minimo`
  - Registra movimiento de entrada automático en `movimientos_inventario`
  - Usuario: 'SISTEMA'
  - Reabastece con (stock_minimo × 2) unidades

### 🔒 Características Avanzadas

- ✅ Normalización 3FN

- ✅ Claves foráneas con integridad referencial   - Campos: Nombre, **Marca**, Talla, Color, **Precio USD**, **IVA %**, Stock, Categoría## 🎯 Las 6 Pantallas Obligatorias

- ✅ Índices optimizados

- ✅ Charset UTF-8 (utf8mb4_unicode_ci)### Funciones Agregación

- ✅ Transacciones ACID en operaciones críticas

- SUM(), AVG(), COUNT(), MIN(), MAX()   

---



## 🎯 FLUJO DE NAVEGACIÓN

---2. **Crear Cliente** (`views/clientes/crear.php`)### 📥 Pantallas de Ingreso (2)

### 1️⃣ Acceso al Sistema

```

Usuario → http://localhost/Proyecto_PHP/

              ↓## 🧪 DATOS DE EJEMPLO   - Campos: Nombre, **Tipo Identificación**, **Número Identificación**, **Provincia**, **Ciudad**1. **Crear Producto** (`views/productos/crear.php`)

    Redirige a auth/login.php (si no hay sesión)

              ↓

    Ingresa credenciales (admin/admin o vendedor1/vendedor)

              ↓- **10 productos** (Adidas, Nike, Levi's, Zara, Puma, etc.)   - Formulario para registrar nuevos productos

    Sistema valida usuario/password

              ↓- **6 clientes** (con identificación Ecuador)

    Guarda datos en $_SESSION

              ↓- **6 ventas** (octubre 2025)### Actualización de Datos (2 pantallas)   - Selección de categoría y proveedor

    Redirige a INDEX.PHP (Dashboard)

```



### 2️⃣ Dashboard Dinámico---3. **Editar Producto** (`views/productos/editar.php`)   - Definición de stock inicial y mínimo

```

INDEX.PHP verifica sesión y rol

         ↓

Muestra módulos según permisos:## 📚 DOCUMENTACIÓN   - ✅ Modificación de datos + **Botón Eliminar**

  - Admin: ve 7 módulos

  - Vendedor: ve 3 módulos

         ↓

Navbar con opciones filtradas por rol| Archivo | Descripción |   2. **Crear Cliente** (`views/clientes/crear.php`)

```

|---------|-------------|

### 3️⃣ Acceso a Módulos

```| `README.md` | Documentación general (este archivo) |4. **Editar Cliente** (`views/clientes/editar.php`)   - Formulario para registrar nuevos clientes

Usuario hace clic en módulo

         ↓| `INSTALACION.md` | Guía de instalación paso a paso |

Vista verifica permiso (requierePermiso())

         ↓| `DOCUMENTACION_SQL.md` | Documentación técnica de BD |   - ✅ Modificación de datos + **Botón Eliminar**   - Soporte para múltiples teléfonos

¿Tiene permiso?

  SÍ → Muestra el módulo

  NO → Redirige a auth/sin_permiso.php

```---   - Campos: nombre, dirección, correo



### 4️⃣ Cierre de Sesión

```

Usuario → Clic en "Cerrar Sesión"## 🔧 CONFIGURACIÓN### Reportes (2 pantallas)

              ↓

    Ejecuta auth/logout.php

              ↓

    Destruye $_SESSION**Conexión BD**: `config/conexion.php`5. **Stock Bajo Mínimo** (`views/reportes/stock_minimo.php`)### ✏️ Pantallas de Actualización (2)

              ↓

    Redirige a auth/login.php

```

```php   - Usa: **VISTA** `vista_stock_bajo`3. **Editar Producto** (`views/productos/editar.php`)

---

private $host = "localhost";

## 🧪 DATOS DE PRUEBA INCLUIDOS

private $db_name = "inventario_tienda";   - Muestra: Productos con stock crítico   - Selector integrado de productos (no requiere listado previo)

### Usuarios (2)

- **Admin**: admin / admin (acceso total)private $username = "root";

- **Vendedor**: vendedor1 / vendedor (acceso limitado)

private $password = "";  // Vacío en XAMPP      - Actualización de datos del producto

### Productos (5)

- Laptop HP, Mouse Logitech, Camiseta Nike, Arroz Premium, Balón Adidas```

- Precios: desde $4.50 hasta $650.00

- Stock configurado con alertas6. **Ventas por Fechas** (`views/reportes/ventas.php`)   - Modificación de categoría, proveedor y stock



### Clientes (3)---

- Juan Pérez (Quito), María López (Guayaquil), Pedro Ramírez (Cuenca)

- Con identificación Ecuador válida   - Usa: **STORED PROCEDURE** `sp_reporte_ventas_fechas`



### Ventas (3)## ✅ VERIFICACIÓN

- Facturas de ejemplo con diferentes métodos de pago

- Cálculo correcto de IVA 15%   - Características:4. **Editar Cliente** (`views/clientes/editar.php`)



---### Checklist



## 🔧 CONFIGURACIÓN- [ ] Apache y MySQL corriendo     - Filtro por rango de fechas   - Selector integrado de clientes (no requiere listado previo)



### Conexión a Base de Datos- [ ] BD `inventario_tienda` creada

**Archivo**: `config/conexion.php`

- [ ] 8 tablas importadas     - Estadísticas (total ventas, ingresos, promedio)   - Actualización de datos del cliente

```php

private $host = "localhost";- [ ] 3 vistas creadas

private $db_name = "inventario_tienda";

private $username = "root";- [ ] 1 Stored Procedure     - **Botón "Ver"** expandible para mostrar productos comprados   - Gestión de teléfonos (agregar/eliminar)

private $password = "";  // Vacío en XAMPP por defecto

```- [ ] 1 Trigger



### Funciones de Autenticación- [ ] Sistema accesible     - Cálculo de IVA 15% por producto

**Archivo**: `config/auth.php`



Funciones disponibles:

- `estaAutenticado()` - Verifica si hay sesión activa### Pruebas Rápidas     - Totales por factura### 📊 Pantallas de Reportes (2)

- `obtenerUsuario()` - Retorna datos del usuario logueado

- `tienePermiso($modulo)` - Verifica permiso específico```sql

- `requiereAutenticacion()` - Redirige a login si no hay sesión

- `requierePermiso($modulo)` - Redirige si no tiene permiso-- Probar VISTA5. **Reporte de Stock Bajo Mínimo** (`views/reportes/stock_minimo.php`)

- `esAdmin()` - Verifica si el usuario es admin

- `esVendedor()` - Verifica si el usuario es vendedorSELECT * FROM vista_detalle_ventas;



---### Extra: Generar Venta   - Lista productos con stock por debajo del mínimo



## ✅ CHECKLIST DE VERIFICACIÓN-- Probar STORED PROCEDURE



### InstalaciónCALL sp_reporte_ventas_fechas('2025-10-01', '2025-10-31');7. **Generar Venta** (`views/ventas/generar.php`)   - Indicadores visuales de nivel crítico

- [ ] XAMPP instalado y funcionando

- [ ] Apache corriendo (puerto 80)

- [ ] MySQL corriendo (puerto 3306)

- [ ] Proyecto copiado en `C:\xampp\htdocs\Proyecto_PHP\`-- Probar TRIGGER   - Selección de cliente   - Información de proveedor para reposición

- [ ] Base de datos `inventario_tienda` creada

- [ ] Archivo SQL importado correctamenteUPDATE Producto SET stock = 3 WHERE id_producto = 1;

- [ ] 8 tablas visibles en phpMyAdmin

- [ ] 3 vistas creadas

- [ ] 1 procedimiento almacenado

- [ ] Usuarios precargados en tabla `usuarios````



### Funcionalidad   - Múltiples productos6. **Reporte de Ventas por Fechas** (`views/reportes/ventas.php`)

- [ ] Login funciona con ambos usuarios

- [ ] Admin ve 7 módulos en dashboard---

- [ ] Vendedor ve solo 3 módulos

- [ ] Crear producto funciona   - Cálculo automático de totales en USD   - Filtrado por rango de fechas

- [ ] Crear cliente funciona

- [ ] Editar producto (solo admin)## 🏆 CUMPLIMIENTO DE REQUISITOS

- [ ] Editar cliente (solo admin)

- [ ] Reporte stock mínimo muestra datos   - Total de ventas y promedio

- [ ] Reporte ventas muestra estadísticas

- [ ] Generar venta calcula IVA correctamente| Requisito | Estado |

- [ ] Cierre de sesión funciona

- [ ] Acceso sin login redirige a login|-----------|--------|---   - Detalles de cada factura

- [ ] Acceso sin permiso muestra página de error

| 2 pantallas ingreso | ✅ 100% |

---

| 2 pantallas actualización | ✅ 100% |

## 🧪 CASOS DE PRUEBA

| 2 reportes | ✅ 100% |

### ✅ Test 1: Login como Admin

1. Ir a: `http://localhost/Proyecto_PHP/`| Vistas SQL | ✅ 3 vistas |## 🚀 INSTALACIÓN RÁPIDA## 🚀 Instalación y Puesta en Marcha

2. Ingresar: `admin` / `admin`

3. **Resultado**: Dashboard con 7 tarjetas (todos los módulos)| Stored Procedures | ✅ 1 SP |



### ✅ Test 2: Login como Vendedor| Triggers | ✅ 1 Trigger |

1. Cerrar sesión

2. Ingresar: `vendedor1` / `vendedor`| Funciones agregación | ✅ 5 funciones |

3. **Resultado**: Dashboard con 3 tarjetas (crear productos, clientes, ventas)

| Normalización 3FN | ✅ Completa |### Requisitos### ✅ Requisitos Previos

### ✅ Test 3: Acceso Sin Permiso

1. Login como vendedor

2. Intentar acceder: `views/productos/editar.php`

3. **Resultado**: Redirige a `auth/sin_permiso.php`---- XAMPP (Apache + MySQL + PHP 8.x)



### ✅ Test 4: Crear Producto

1. Login como vendedor o admin

2. Clic en "Nuevo Producto"## 📞 SOPORTE- Navegador web moderno- **XAMPP** instalado (PHP 8.2 + MySQL)

3. Llenar formulario y guardar

4. **Resultado**: Producto creado correctamente



### ✅ Test 5: Reporte de Ventas- **Sistema**: `http://localhost/Proyecto_PHP/`- **Navegador web** moderno (Chrome, Firefox, Edge)

1. Login como admin

2. Clic en "Reporte de Ventas"- **phpMyAdmin**: `http://localhost/phpmyadmin`

3. Seleccionar rango de fechas

4. **Resultado**: Lista de ventas + estadísticas- **SQL**: `sql/inventario_tienda_COMPLETO.sql`### Pasos



### ✅ Test 6: Trigger de Stock

1. Ir a phpMyAdmin → SQL

2. Ejecutar: `UPDATE productos SET stock_actual = 3 WHERE id = 1;`---### 📦 Pasos de Instalación (5 minutos)

3. Ver tabla `movimientos_inventario`

4. **Resultado**: Registro automático de alerta



---## 🚀 ESTADO1. **Iniciar XAMPP**



## 🐛 SOLUCIÓN DE PROBLEMAS



### ❌ Error: "Connection failed"✅ **SISTEMA COMPLETO Y FUNCIONAL**   ```#### 1️⃣ Instalar XAMPP

**Causa**: MySQL no está corriendo o credenciales incorrectas



**Solución**:

1. Verifica que MySQL esté en verde en XAMPP- Base de datos unificada   - Start Apache   - Descarga XAMPP desde [https://www.apachefriends.org/](https://www.apachefriends.org/)

2. Revisa `config/conexion.php` (usuario: root, password: vacío)

- Código actualizado Ecuador

### ❌ Error: "Table doesn't exist"

**Causa**: El archivo SQL no se importó- Documentación simplificada   - Start MySQL   - Instala XAMPP en tu sistema (ubicación predeterminada: `C:\xampp`)



**Solución**:- Listo para usar

1. Ve a phpMyAdmin: `http://localhost/phpmyadmin`

2. Selecciona base `inventario_tienda`   ```   - Asegúrate de instalar **Apache** y **MySQL**

3. Si no tiene tablas, importa de nuevo `sql/inventario_tienda_COMPLETO.sql`

---

### ❌ Error: "Cannot modify header information"

**Causa**: Espacios antes de `<?php` o BOM



**Solución**:**Desarrollado para Ecuador** 🇪🇨  

- Guarda todos los archivos PHP con encoding **UTF-8 sin BOM**

- No debe haber espacios antes de `<?php`**Versión 2.0 - Octubre 2025**2. **Importar Base de Datos**#### 2️⃣ Copiar el Proyecto



### ❌ Página en blanco

**Causa**: Error de PHP no mostrado   ```   ```



**Solución**:   - Abrir: http://localhost/phpmyadmin   Copia toda la carpeta del proyecto a:

1. Abre `config/conexion.php`

2. Agrega después de `<?php`:   - Importar: sql/inventario_tienda_COMPLETO.sql   C:\xampp\htdocs\Proyecto_PHP

   ```php

   error_reporting(E_ALL);   ```   

   ini_set('display_errors', 1);

   ```   La estructura debe quedar así:

3. Recarga y verás el error específico

3. **Acceder al Sistema**   C:\xampp\htdocs\Proyecto_PHP\index.php

### ❌ Apache no inicia (Puerto 80 ocupado)

**Causa**: Skype u otro programa usa el puerto 80   ```   C:\xampp\htdocs\Proyecto_PHP\config\



**Solución**:   http://localhost/Proyecto_PHP/   C:\xampp\htdocs\Proyecto_PHP\models\

1. En XAMPP, Config → httpd.conf

2. Busca: `Listen 80`   ```   C:\xampp\htdocs\Proyecto_PHP\views\

3. Cambia a: `Listen 8080`

4. Reinicia Apache   C:\xampp\htdocs\Proyecto_PHP\sql\

5. Accede con: `http://localhost:8080/Proyecto_PHP/`

📖 **Guía detallada**: Ver `INSTALACION_RAPIDA.md`   ...

---

   ```

## 🏆 CUMPLIMIENTO DE REQUISITOS ACADÉMICOS

---

| Requisito | Estado | Implementación |

|-----------|--------|----------------|#### 3️⃣ Iniciar Servicios de XAMPP

| 2 pantallas ingreso | ✅ 100% | `productos/crear.php`, `clientes/crear.php` |

| 2 pantallas actualización | ✅ 100% | `productos/editar.php`, `clientes/editar.php` |## 📂 ESTRUCTURA DEL PROYECTO   - Abre **XAMPP Control Panel**

| 2 reportes | ✅ 100% | `stock_minimo.php` (VISTA), `ventas.php` (SP) |

| Vistas SQL | ✅ 300% | 3 vistas implementadas y usadas |

| Stored Procedures | ✅ 100% | 1 SP con 2 conjuntos de resultados |

| Triggers | ✅ 100% | 1 Trigger automático funcional |```   - Haz clic en **Start** junto a **MySQL**

| Funciones agregación | ✅ 100% | SUM, AVG, COUNT, MIN, MAX en SP |

| Normalización 3FN | ✅ 100% | 8 tablas normalizadas |Proyecto_PHP/   - Espera a que ambos servicios estén en verde (Running)

| **Sistema de Login** | ✅ EXTRA | Con roles y permisos diferenciados |

| **Control de Acceso** | ✅ EXTRA | Por rol (admin/vendedor) |├── sql/



---│   └── inventario_tienda_COMPLETO.sql  ⭐ ARCHIVO SQL UNIFICADO#### 4️⃣ Crear la Base de Datos



## 📚 DOCUMENTACIÓN ADICIONAL├── config/   - Abre tu navegador



| Archivo | Descripción |│   └── conexion.php                     Conexión PDO a MySQL   - Ve a: `http://localhost/phpmyadmin`

|---------|-------------|

| `SISTEMA_AUTENTICACION.md` | Documentación completa del sistema de login |├── models/   - Haz clic en **"Nuevo"** en el panel izquierdo

| `GUIA_PRUEBAS_LOGIN.md` | Casos de prueba detallados del login |

| `ESTRUCTURA_VISUAL.md` | Diagramas y visualización del proyecto |│   ├── Cliente.php                      (con campos Ecuador)   - En "Nombre de la base de datos": escribe `inventario_tienda`

| `REORGANIZACION_AUTH.md` | Cambios en la estructura de carpetas |

| `DOCUMENTACION_SQL.md` | Documentación técnica de la base de datos |│   ├── Producto.php                     (con marca e IVA)   - En "Cotejamiento": selecciona `utf8mb4_unicode_ci`



---│   ├── FacturaVenta.php   - Haz clic en **"Crear"**



## 🎨 CARACTERÍSTICAS DE INTERFAZ│   ├── Categoria.php



- ✅ **Diseño Responsive**: Funciona en desktop, tablet y móvil│   ├── Proveedor.php#### 5️⃣ Importar el Archivo SQL

- ✅ **Bootstrap 5.3**: Framework CSS moderno

- ✅ **Iconos**: Bootstrap Icons integrados│   └── MovimientoInventario.php   - En phpMyAdmin, selecciona la base de datos **`inventario_tienda`** (panel izquierdo)

- ✅ **Efectos Visuales**: Hover, animaciones suaves

- ✅ **Confirmaciones**: JavaScript para acciones críticas├── views/   - Ve a la pestaña **"Importar"**

- ✅ **Alertas**: Mensajes de éxito/error claros

- ✅ **Navbar Dinámica**: Se adapta según rol del usuario│   ├── productos/   - Haz clic en **"Seleccionar archivo"**

- ✅ **Dashboard Personalizado**: Muestra solo módulos permitidos

   - Navega hasta: `C:\xampp\htdocs\Proyecto_PHP\sql\inventario_tienda_COMPLETO.sql`

---

│   │   └── editar.php                   (marca + IVA + eliminar)   - Selecciónalo y haz clic en **"Abrir"**

## 🔒 CARACTERÍSTICAS DE SEGURIDAD

│   ├── clientes/   - Desplázate hacia abajo y haz clic en **"Continuar"**

1. ✅ **Autenticación Obligatoria**: No se accede sin login

2. ✅ **Control de Roles**: Admin vs Vendedor│   │   ├── crear.php                    (identificación Ecuador)   - Espera el mensaje de éxito: ✅ "Importación finalizada correctamente"

3. ✅ **Validación de Permisos**: En cada vista

4. ✅ **Sesiones PHP**: Manejo seguro de sesiones│   │   └── editar.php                   (identificación + eliminar)

5. ✅ **PDO con Prepared Statements**: Prevención de SQL Injection

6. ✅ **Sanitización de Datos**: `htmlspecialchars()` en salidas│   ├── reportes/#### 6️⃣ Verificar la Importación

7. ✅ **Transacciones SQL**: Control ACID en operaciones críticas

8. ✅ **Claves Foráneas**: Integridad referencial│   │   ├── stock_minimo.php             (usa VISTA)   - En phpMyAdmin, haz clic en la base de datos `inventario_tienda`

9. ✅ **Redirecciones Automáticas**: Si no hay sesión o permisos

│   │   └── ventas.php                   (usa STORED PROCEDURE)   - Deberías ver **8 tablas**:

---

│   └── ventas/     - Categoria

## 📞 URLS DEL SISTEMA

│       └── generar.php                  (métodos pago Ecuador)     - Cliente

### Producción

- **Login**: `http://localhost/Proyecto_PHP/auth/login.php`├── public/     - DetalleVenta

- **Dashboard**: `http://localhost/Proyecto_PHP/index.php`

- **Sistema**: `http://localhost/Proyecto_PHP/` (redirige al login)│   ├── css/     - FacturaVenta



### Herramientas│   │   └── style.css     - MovimientoInventario

- **phpMyAdmin**: `http://localhost/phpmyadmin`

- **XAMPP Panel**: Abre desde el menú de inicio│   └── js/     - Producto



---│       └── main.js     - Proveedor



## 🚀 ESTADO DEL PROYECTO

### ✅ SISTEMA 100% COMPLETO Y FUNCIONAL



- ✅ Base de datos normalizada (3FN)├── VERIFICACION_COMPLETA_SISTEMA.md     📖 Documentación técnica   - Haz clic en alguna tabla (ej: Producto) → pestaña "Examinar" para ver datos de ejemplo

- ✅ 8 tablas con datos de prueba

- ✅ 3 vistas SQL funcionales

- ✅ 1 stored procedure usado en reportes

- ✅ 1 trigger de alerta automática```#### 7️⃣ Acceder al Sistema

- ✅ Sistema de login con roles

- ✅ 7 módulos protegidos por permisos   - Abre tu navegador

- ✅ Interfaz responsive con Bootstrap 5

- ✅ Adaptado 100% para Ecuador---   - Ve a: **`http://localhost/Proyecto_PHP/index.php`**

- ✅ Documentación completa

- ✅ Listo para presentación/producción   - Deberías ver la página principal con 6 tarjetas (las 6 pantallas del sistema)



---## 🎯 ELEMENTOS SQL AVANZADOS IMPLEMENTADOS



## 🎯 PRÓXIMOS PASOS (Opcional)### 🎯 Verificación Rápida



Si quieres seguir mejorando el proyecto:### ✅ Vistas (3)



1. ➕ Agregar más roles (almacenero, supervisor)- [x] `vista_stock_bajo` - Productos con stock críticoPara confirmar que todo funciona:

2. 📧 Sistema de recuperación de contraseña

3. 📊 Dashboard con gráficos estadísticos- [x] `vista_ventas_completas` - Resumen de todas las ventas

4. 📄 Generación de PDF para facturas

5. 🔔 Sistema de notificaciones en tiempo real- [x] `vista_detalle_ventas` - **Detalle con cálculo automático de IVA 15%**1. **Página principal carga**: `http://localhost/Proyecto_PHP/index.php` ✅

6. 📱 API REST para aplicación móvil

7. 🌐 Desplegar en servidor web (hosting)2. **Crear producto funciona**: Clic en "Nuevo Producto" → llenar formulario → Guardar ✅



---### ✅ Stored Procedures (1)3. **Reporte stock mínimo**: Clic en "Stock Bajo Mínimo" → debe mostrar productos ✅



## 📄 LICENCIA- [x] `sp_reporte_ventas_fechas` - Reporte con 2 resultados:4. **Reporte ventas**: Clic en "Reporte de Ventas" → seleccionar fechas → debe mostrar datos ✅



Este es un proyecto académico desarrollado con fines educativos.  - Resultado 1: Lista de ventas



---  - Resultado 2: Estadísticas agregadas### 🔧 Solución de Problemas Comunes



## 👨‍💻 INFORMACIÓN DEL PROYECTO



- **Tipo**: Proyecto Académico - Base de Datos### ✅ Triggers (1)#### ❌ Error: "Connection failed"

- **Requerimiento**: 2+2+2 pantallas (ingreso, actualización, reportes)

- **Fecha**: Octubre 2025- [x] `tr_restock_producto` - **Alerta automática de re-stock****Causa**: MySQL no está corriendo o credenciales incorrectas

- **País**: Ecuador 🇪🇨

- **Versión**: 3.0 (con sistema de autenticación)  - Se activa al actualizar producto



---  - Si `stock < stock_minimo`**Solución**:



## 🎉 ¡SISTEMA LISTO PARA USAR!  - Inserta registro en `MovimientoInventario`1. Abre XAMPP Control Panel



Para comenzar:  - Sugiere cantidad de pedido2. Verifica que MySQL esté en **verde** (Running)



```bash3. Si no, haz clic en "Start" junto a MySQL

1. Inicia XAMPP (Apache + MySQL)

2. Importa el SQL en phpMyAdmin### ✅ Funciones de Agregación4. Si el problema persiste, verifica `config/conexion.php`:

3. Abre: http://localhost/Proyecto_PHP/

4. Ingresa con: admin / admin- [x] `SUM()` - Totales de ventas   ```php

```

- [x] `AVG()` - Promedio de ventas   private $username = "root";

**¡Disfruta del sistema!** 🚀

- [x] `COUNT()` - Cantidad de registros   private $password = "";  // Dejar vacío en XAMPP por defecto

---

- [x] `MIN()` - Venta mínima   ```

**Desarrollado con ❤️ para Ecuador**  

**Sistema Completo de Inventario con Autenticación**  - [x] `MAX()` - Venta máxima

**Versión 3.0 - Octubre 2025**

#### ❌ Error: "Table doesn't exist"

### ✅ Otros**Causa**: El archivo SQL no se importó correctamente

- [x] Índices optimizados (8 índices)

- [x] Foreign Keys con cascada**Solución**:

- [x] Normalización 3FN1. Ve a phpMyAdmin: `http://localhost/phpmyadmin`

- [x] Charset UTF-8 (utf8mb4)2. Selecciona base de datos `inventario_tienda`

3. Si no tiene tablas, importa de nuevo el archivo `sql/inventario_tienda_COMPLETO.sql`

---4. Asegúrate de que el archivo se importó completamente (busca mensaje de éxito)



## 🧪 DATOS DE PRUEBA#### ❌ Error: "Cannot modify header information"

**Causa**: Espacios o BOM antes de `<?php`

### Productos (10)

- Camisetas: Adidas ($15.99), Nike ($18.99)**Solución**:

- Pantalones: Levi's ($45.99), Dockers ($39.99)- Guarda todos los archivos PHP con encoding **UTF-8 sin BOM**

- Vestidos: Zara ($59.99), Mango ($75.99)- Asegúrate de que no haya espacios antes de `<?php`

- Accesorios: Puma ($12.50), Tommy Hilfiger ($25.00)

- Calzado: Reebok ($79.99), Clarks ($89.99)#### ❌ Página en blanco o error 500

**Causa**: Error de PHP no mostrado

### Clientes (6)

- María González - Cédula 1712345678 - Quito, Pichincha**Solución**:

- Carlos Ramírez - Cédula 0912345678 - Guayaquil, Guayas1. Abre `config/conexion.php`

- Ana López - RUC 0102345678001 - Cuenca, Azuay2. Agrega al inicio (después de `<?php`):

- Roberto Silva - Ambato, Tungurahua   ```php

- Laura Fernández - Riobamba, Chimborazo   error_reporting(E_ALL);

- Cliente Genérico   ini_set('display_errors', 1);

   ```

### Ventas (6 facturas - Octubre 2025)3. Recarga la página y verás el error específico

- Fechas: 15 al 25 de octubre 2025

- Métodos: Efectivo, Tarjeta, Transferencia#### ❌ Apache no inicia (Puerto 80 ocupado)

- Rango: $18.39 - $252.77**Causa**: Skype u otro programa usa el puerto 80



---**Solución**:

1. En XAMPP Control Panel, haz clic en "Config" junto a Apache

## 📚 DOCUMENTACIÓN2. Selecciona "httpd.conf"

3. Busca: `Listen 80`

| Archivo | Descripción |4. Cámbialo a: `Listen 8080`

|---------|-------------|5. Guarda y reinicia Apache

| `INSTALACION_RAPIDA.md` | Guía paso a paso de instalación |6. Ahora accede con: `http://localhost:8080/Proyecto_PHP/index.php`

| `VERIFICACION_COMPLETA_SISTEMA.md` | Documentación técnica completa |

| `CORRECCION_REPORTE_VENTAS.md` | Correcciones del botón "Ver" |## 📊 Base de Datos



---### Elementos Avanzados Implementados



## 🔧 CONFIGURACIÓN

### Conexión a Base de Datos

**Archivo**: `config/conexion.php`  

- **1 Stored Procedure**: 

```php  - `sp_reporte_ventas_fechas`: Usado en reporte de ventas por fechas

private $host = "localhost";  

private $db_name = "inventario_tienda";- **Transacciones**: Implementadas en modelo `FacturaVenta.php`

private $username = "root";  - Control ACID (Atomicity, Consistency, Isolation, Durability)

private $password = "";  // Vacío en XAMPP  - Rollback automático en caso de errores

```

**Principio aplicado**: Calidad sobre cantidad - TODO lo implementado se USA en el sistema.

---

### Diagrama E-R

## ✅ VERIFICACIÓN DEL SISTEMA

El sistema utiliza las siguientes tablas:

### Checklist de Instalación

- [ ] Apache y MySQL corriendo- **Proveedor**: Información de proveedores

- [ ] Base de datos `inventario_tienda` creada- **Categoria**: Categorías de productos

- [ ] 8 tablas importadas- **Producto**: Productos del inventario

- [ ] 3 vistas creadas- **Cliente**: Información de clientes

- [ ] 1 Stored Procedure creado

- [ ] 1 Trigger creado

- [ ] Página principal carga: `http://localhost/Proyecto_PHP/`

- [ ] Hay productos de ejemplo

- [ ] Hay 6 clientes de ejemplo

- [ ] Hay 6 ventas de ejemplo### Normalización



### Probar TRIGGER- Cumple con la 3ra Forma Normal (3FN)

```sql- Uso de claves foráneas con integridad referencial

-- Ejecutar en phpMyAdmin → SQL- Restricciones CHECK para prevenir stock negativo

UPDATE Producto SET stock = 3 WHERE id_producto = 1;- Índices para optimizar consultas

SELECT * FROM MovimientoInventario WHERE descripcion LIKE '%ALERTA%';

-- Debería aparecer un registro de alerta automática## 🔧 Funcionalidades Principales

```

### 1. Gestión de Productos (Ingreso y Actualización)

### Probar STORED PROCEDURE- ✅ Crear nuevos productos con categoría y proveedor

```sql- ✅ Editar productos existentes con selector integrado

-- Ejecutar en phpMyAdmin → SQL- ✅ Control de stock mínimo y actual

CALL sp_reporte_ventas_fechas('2025-10-01', '2025-10-31');- ✅ Prevención de stock negativo mediante restricciones DB

-- Debería retornar 6 ventas + estadísticas

```### 2. Gestión de Clientes (Ingreso y Actualización)

- ✅ Crear nuevos clientes con datos completos

### Probar VISTA- ✅ Editar clientes existentes con selector integrado

```sql- ✅ Gestionar múltiples teléfonos por cliente

-- Ejecutar en phpMyAdmin → SQL- ✅ Validación de correos electrónicos

SELECT * FROM vista_detalle_ventas;

-- Debería mostrar productos con IVA calculado### 3. Sistema de Reportes

```- ✅ **Stock Bajo Mínimo** (usa VISTA `vista_stock_bajo`):

  - Identifica productos que necesitan reposición

---  - Indicadores visuales (Sin Stock, Crítico, En Mínimo)

  - Información de proveedor para contacto

## 🎯 CARACTERÍSTICAS DESTACADAS  - Ordenado por nivel de urgencia

  - **Campo calculado**: `estado_stock` se genera automáticamente en la BD

### 🇪🇨 Adaptación Ecuador  

- ✅ Moneda USD ($)- ✅ **Ventas por Fechas** (usa STORED PROCEDURE `sp_reporte_ventas_fechas`):

- ✅ IVA 15%  - Filtrado por rango de fechas personalizado

- ✅ Identificación (Cédula/RUC/Pasaporte)  - Retorna 2 conjuntos de datos:

- ✅ 24 provincias    1. Lista de ventas con detalles de cliente

- ✅ Métodos de pago locales    2. Estadísticas calculadas (total, promedio, mín/máx)

  - Más eficiente que cálculos en PHP

### 💡 Funcionalidades Avanzadas  - Detalles de método de pago y cantidad de items

- ✅ Cálculo automático de IVA por producto

- ✅ Sistema de alertas automáticas (TRIGGER)### 4. Integridad de Datos (Backend)

- ✅ Reportes con estadísticas (STORED PROCEDURE)- ✅ Transacciones SQL implementadas en `models/FacturaVenta.php` (BEGIN/COMMIT/ROLLBACK)

- ✅ Detalles expandibles en reportes (Bootstrap collapse)- ✅ Modelo preparado para registro de ventas con control ACID

- ✅ Validaciones de FK (no permite eliminar si hay relaciones)- ✅ Actualización de inventario mediante MovimientoInventario

- ✅ Transacciones SQL en ventas- ✅ Restricciones de integridad referencial con claves foráneas



### 🎨 Interfaz## 🔒 Seguridad

- ✅ Bootstrap 5.3 responsive

- ✅ Iconos Bootstrap Icons- Uso de PDO con Prepared Statements (prevención de SQL Injection)

- ✅ Confirmaciones JavaScript- Sanitización de datos con `htmlspecialchars()`

- ✅ Validaciones de formularios- Validación de datos en servidor

- ✅ Tablas con diseño moderno- Transacciones SQL para operaciones críticas

- Manejo de errores con try/catch

---

## 🎨 Interfaz de Usuario

## 📞 SOPORTE

- Diseño responsive con Bootstrap 5

### URLs del Sistema- Paleta de colores moderna

- **Sistema**: `http://localhost/Proyecto_PHP/`- Iconos de Bootstrap Icons

- **phpMyAdmin**: `http://localhost/phpmyadmin`- Efectos hover y animaciones

- Alertas y mensajes de confirmación

### Archivos Clave- Impresión de documentos

- **SQL Completo**: `sql/inventario_tienda_COMPLETO.sql`

- **Conexión**: `config/conexion.php`## 📝 Datos de Ejemplo

- **Página Principal**: `INDEX.PHP`

El script SQL incluye datos de ejemplo:

---- 5 categorías de productos

- 3 proveedores

## 🏆 CUMPLIMIENTO DE REQUISITOS- 6 productos de ejemplo

- 3 clientes con teléfonos

| Requisito | Estado | Implementación |

|-----------|--------|----------------|## 🧪 Pruebas Recomendadas

| 2 pantallas ingreso | ✅ 100% | productos/crear.php, clientes/crear.php |

| 2 pantallas actualización | ✅ 100% | productos/editar.php, clientes/editar.php |### Pruebas de Pantallas de Ingreso

| 2 reportes | ✅ 100% | stock_minimo.php (VISTA), ventas.php (SP) |1. **Crear un producto** con todos los campos y verificar que se guarde

| Vistas SQL | ✅ 150% | 3 vistas implementadas |2. **Crear un cliente** con múltiples teléfonos separados por comas

| Stored Procedures | ✅ 100% | 1 SP con 2 resultados |3. Verificar que las validaciones funcionen (campos obligatorios)

| Triggers | ✅ 100% | 1 Trigger automático |

| Funciones agregación | ✅ 100% | SUM, AVG, COUNT, MIN, MAX |### Pruebas de Pantallas de Actualización

| Normalización 3FN | ✅ 100% | 8 tablas normalizadas |4. **Editar un producto** usando el selector integrado

5. **Editar un cliente** y agregar/eliminar teléfonos

---6. Verificar que los cambios se guarden correctamente



## 🚀 ESTADO DEL PROYECTO### Pruebas de Pantallas de Reportes

7. **Generar reporte de stock bajo mínimo** y verificar indicadores

**✅ SISTEMA 100% COMPLETO Y FUNCIONAL**8. **Generar reporte de ventas** filtrando por rango de fechas

9. Verificar cálculos de totales y promedios

- ✅ Base de datos unificada en un solo archivo SQL

- ✅ Todos los modelos PHP actualizados### Pruebas de Integridad

- ✅ Todas las vistas adaptadas para Ecuador10. Intentar crear producto sin categoría (debe fallar)

- ✅ Elementos SQL avanzados implementados11. Verificar que los datos se muestren correctamente en los selectores

- ✅ Documentación completa

- ✅ Datos de prueba incluidos## 📖 Configuración de Base de Datos

- ✅ Listo para presentación/producción

Si necesitas cambiar las credenciales de la base de datos, edita el archivo:

---`config/conexion.php`



**Desarrollado con ❤️ para Ecuador**  ```php

**Versión 2.0 - Octubre 2025**private $host = "localhost";

private $db_name = "inventario_tienda";
private $username = "root";
private $password = "";
```

## 🐛 Solución de Problemas

### Error: "Connection failed"
- Verifica que MySQL esté iniciado en XAMPP
- Comprueba que la base de datos exista
- Revisa las credenciales en `config/conexion.php`

### Error: "Table doesn't exist"
- Asegúrate de haber importado el archivo SQL
- Verifica el nombre de la base de datos

### Error: "Cannot insert... foreign key constraint fails"
- Verifica que existan categorías antes de crear productos
- Asegúrate de seleccionar un producto válido en las ventas

## 📄 Licencia

Este es un proyecto académico para fines educativos.

## 👨‍💻 Autor

Proyecto desarrollado como parte de un trabajo académico de base de datos.

**Cumplimiento**: Sistema implementa exactamente **2+2+2 pantallas** según requerimiento del profesor.

---

**¡Sistema listo para presentar! 🎉**
