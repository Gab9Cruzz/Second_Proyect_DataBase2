# Guía de primer uso en otro dispositivo (Windows)

Esta guía te lleva desde cero hasta tener el sistema funcionando en un equipo nuevo con Windows + XAMPP + MongoDB.

## 1) Requisitos

- XAMPP (Apache + PHP 8.0 o superior)
- MongoDB Community Server (localhost:27017)
- Composer 2+
- Git (opcional, para clonar)

## 2) Instalar y preparar el entorno

1. Instala XAMPP (se recomienda la ruta por defecto `C:\xampp`).
2. Instala MongoDB Community Server y deja el servicio corriendo en `localhost:27017`.
3. Instala Composer desde https://getcomposer.org/ (agrega Composer al PATH cuando lo pida).

### Activar la extensión de MongoDB para PHP (Windows)

El proyecto usa la librería oficial `mongodb/mongodb`, que requiere la extensión nativa `mongodb` en PHP.

- Abre `http://localhost/dashboard/phpinfo.php` (o crea un `phpinfo()` temporal) para ver:
  - Versión de PHP
  - Arquitectura (x64)
  - Si PHP es Thread Safe (TS) o Non Thread Safe (NTS)
- Descarga la DLL que corresponda desde: https://pecl.php.net/package/mongodb
  - Elige la versión que coincida con tu PHP (ej. 8.2), arquitectura (x64) y TS/NTS.
- Copia `php_mongodb.dll` a `C:\xampp\php\ext\`
- Edita `C:\xampp\php\php.ini` y agrega esta línea (si no existe):
  
  ```ini
  extension=mongodb
  ```
  
- Reinicia Apache desde XAMPP y valida en phpinfo() que aparece la sección "mongodb".

En Linux/macOS, normalmente basta con:

```bash
sudo pecl install mongodb
# y luego agregar a php.ini:
# extension=mongodb.so
```

## 3) Obtener el proyecto

Opción A: Clonar (recomendado)

```powershell
cd C:\xampp\htdocs\
git clone https://github.com/Gab9Cruzz/Second_Proyect_DataBase2.git Segundo_Proyecto
```

Opción B: Copiar carpeta manualmente a `C:\xampp\htdocs\Segundo_Proyecto`.

## 4) Instalar dependencias PHP

Desde la carpeta del proyecto:

```powershell
cd C:\xampp\htdocs\Segundo_Proyecto
composer install
```

## 5) Configurar conexión a MongoDB (si fuera necesario)

Por defecto se usa `mongodb://localhost:27017` y la base `inventario_tienda`.
Si tu host/puerto cambian, edita `config/conexion.php`:

```php
$this->host = "mongodb://localhost:27017"; // ajusta si corresponde
$this->db_name = "inventario_tienda";      // puedes cambiar el nombre de BD
```

## 6) Inicializar datos de ejemplo e índices

Ejecuta el script de inicialización:

```powershell
php mongodb/init_data.php
```

Esto creará colecciones, índices y datos de ejemplo (usuarios: admin/admin y vendedor/vendedor).

## 7) Arrancar el servidor y acceder

1. Inicia Apache en XAMPP.
2. Abre en el navegador:
   - http://localhost/Segundo_Proyecto/index.php

Credenciales de prueba:
- Admin: `admin` / `admin`
- Vendedor: `vendedor` / `vendedor`

## 8) Problemas comunes y solución

- "Class 'MongoDB\\Client' not found"
  - Falta la extensión nativa `mongodb` o no está cargada en `php.ini`.
  - Solución: activa la extensión como se indica en la sección de arriba y reinicia Apache.

- "Connection failed" o no conecta a MongoDB
  - Asegúrate de que el servicio de MongoDB está corriendo en `localhost:27017`.
  - Ajusta `config/conexion.php` si usas otro host/puerto.

- Página en blanco o errores ocultos
  - Activa errores en desarrollo agregando temporalmente al inicio de un PHP:
    ```php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ```

- No carga CSS/JS
  - Verifica que accedes con la ruta correcta: `http://localhost/Segundo_Proyecto/`.
  - Si cambiaste el nombre de la carpeta, actualiza la URL.

## 9) Siguientes pasos

- Revisa la guía general: `docs/general.md`
- Consulta la guía técnica de MongoDB: `docs/mongodb.md`
- Lee la comparativa MySQL vs MongoDB: `docs/mysql-vs-mongodb.md`

Si necesitas una guía para Linux/macOS o ayuda con despliegues, indícalo y la agregamos.
