# ⚠️ OBSOLETO: Esta guía fue reemplazada por `docs/general.md`.
# 🔧 GUÍA DE INSTALACIÓN - MONGODB PARA PHP (XAMPP)

**Proyecto**: Sistema de Inventario con MongoDB  
**Fecha**: 16 de noviembre de 2025  
**Sistema**: Windows + XAMPP + PHP 8.2.12

---

## 📋 CHECKLIST DE COMPONENTES

- [ ] MongoDB Community Server (Base de datos)
- [ ] MongoDB PHP Extension (mongodb.dll)
- [ ] Composer (Gestor de paquetes PHP)
- [ ] MongoDB PHP Library (vía Composer)
- [ ] MongoDB Compass (Opcional - GUI para visualizar datos)

---

## 🗄️ PASO 1: INSTALAR MONGODB SERVER

### 1.1 Descargar MongoDB

**Link de descarga**: https://www.mongodb.com/try/download/community

**Configuración recomendada**:
- **Versión**: MongoDB 7.0 Community Server
- **Plataforma**: Windows x64
- **Paquete**: MSI

### 1.2 Instalación

1. Ejecuta el instalador `.msi`
2. Selecciona: **"Complete"** (Instalación completa)
3. ✅ **IMPORTANTE**: Marca la opción:
   ```
   ☑ Install MongoDB as a Service
   ```
4. ✅ Marca también:
   ```
   ☑ Install MongoDB Compass
   ```
   (Herramienta gráfica para visualizar la base de datos)

5. Carpeta de instalación predeterminada:
   ```
   C:\Program Files\MongoDB\Server\7.0\
   ```

6. Completa la instalación

### 1.3 Verificar Instalación

Abre PowerShell como Administrador y ejecuta:

```powershell
# Verificar que el servicio esté corriendo
Get-Service MongoDB

# Debería mostrar: Status: Running
```

Si no está corriendo:
```powershell
Start-Service MongoDB
```

### 1.4 Verificar Conexión

```powershell
# Probar conexión
"C:\Program Files\MongoDB\Server\7.0\bin\mongosh.exe"
```

Deberías ver:
```
Current Mongosh Log ID: ...
Connecting to: mongodb://127.0.0.1:27017/
Using MongoDB: 7.0.x
```

Escribe `exit` para salir.

✅ **MongoDB Server instalado correctamente**

---

## 🔌 PASO 2: INSTALAR EXTENSIÓN PHP MONGODB

PHP necesita la extensión `mongodb` para comunicarse con MongoDB.

### 2.1 Descargar la Extensión

**Link**: https://pecl.php.net/package/mongodb

**Para PHP 8.2 Windows x64 (tu versión de XAMPP)**:

1. Ve a: https://pecl.php.net/package/mongodb/1.19.4/windows
2. Descarga: **php_mongodb-1.19.4-8.2-ts-vs16-x64.zip**
   - `8.2` = PHP 8.2
   - `ts` = Thread Safe (XAMPP usa esta versión)
   - `vs16` = Visual C++ 2019
   - `x64` = 64 bits

**Link directo**: 
```
https://windows.php.net/downloads/pecl/releases/mongodb/1.19.4/php_mongodb-1.19.4-8.2-ts-vs16-x64.zip
```

### 2.2 Instalar la Extensión

1. Extrae el archivo ZIP
2. Copia `php_mongodb.dll` a:
   ```
   C:\xampp\php\ext\
   ```

3. Abre el archivo `php.ini` de XAMPP:
   ```
   C:\xampp\php\php.ini
   ```

4. Busca la sección de extensiones (cerca de la línea 900-1000):
   ```ini
   ;;;;;;;;;;;;;;;;;;;;;;
   ; Dynamic Extensions ;
   ;;;;;;;;;;;;;;;;;;;;;;
   ```

5. Añade esta línea:
   ```ini
   extension=mongodb
   ```

6. Guarda el archivo

### 2.3 Reiniciar Apache

1. Abre el **Panel de Control de XAMPP**
2. Detén Apache (Stop)
3. Inicia Apache (Start)

### 2.4 Verificar Extensión

Crea un archivo en `C:\xampp\htdocs\info.php`:

```php
<?php
phpinfo();
?>
```

Abre en el navegador: http://localhost/info.php

Busca la sección **"mongodb"** - debe aparecer con la versión instalada.

O verifica desde terminal:
```powershell
C:\xampp\php\php.exe -m | Select-String "mongodb"
```

Debería mostrar: `mongodb`

✅ **Extensión PHP MongoDB instalada**

---

## 📦 PASO 3: INSTALAR COMPOSER

Composer es el gestor de paquetes de PHP (como npm para Node.js).

### 3.1 Descargar Composer

**Link**: https://getcomposer.org/Composer-Setup.exe

### 3.2 Instalación

1. Ejecuta `Composer-Setup.exe`
2. En "Choose the command-line PHP you want to use":
   - Selecciona: `C:\xampp\php\php.exe`
3. Completa la instalación con opciones predeterminadas

### 3.3 Verificar Composer

```powershell
composer --version
```

Debería mostrar:
```
Composer version 2.x.x
```

✅ **Composer instalado correctamente**

---

## 📚 PASO 4: INSTALAR MONGODB PHP LIBRARY

Esta es la librería de alto nivel para trabajar con MongoDB.

### 4.1 Navegar al Proyecto

```powershell
cd C:\xampp\htdocs\Segundo_Proyecto
```

### 4.2 Inicializar Composer (si no existe composer.json)

```powershell
composer init
```

Presiona Enter en todas las opciones (valores predeterminados).

### 4.3 Instalar MongoDB Library

```powershell
composer require mongodb/mongodb
```

Esto creará:
- `composer.json` (archivo de configuración)
- `composer.lock` (versiones exactas)
- `vendor/` (carpeta con la librería)

### 4.4 Verificar Instalación

Verifica que existe:
```
C:\xampp\htdocs\Segundo_Proyecto\vendor\mongodb\mongodb\
```

✅ **MongoDB PHP Library instalada**

---

## 🎨 PASO 5 (OPCIONAL): MONGODB COMPASS

MongoDB Compass es una interfaz gráfica para visualizar y gestionar tus bases de datos.

Si no se instaló automáticamente con MongoDB:

**Link**: https://www.mongodb.com/try/download/compass

### Conectar con Compass

1. Abre MongoDB Compass
2. Usa la URI de conexión:
   ```
   mongodb://localhost:27017
   ```
3. Click en "Connect"

Verás todas tus bases de datos y colecciones visualmente.

✅ **MongoDB Compass instalado (opcional pero recomendado)**

---

## ✅ VERIFICACIÓN FINAL

### Test de Conexión PHP + MongoDB

Crea un archivo `test_mongodb.php` en `C:\xampp\htdocs\`:

```php
<?php
require_once 'Segundo_Proyecto/vendor/autoload.php';

try {
    // Crear cliente MongoDB
    $client = new MongoDB\Client("mongodb://localhost:27017");
    
    // Listar bases de datos
    echo "✅ Conexión exitosa a MongoDB\n\n";
    echo "Bases de datos disponibles:\n";
    
    foreach ($client->listDatabases() as $db) {
        echo "- " . $db->getName() . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}
?>
```

Ejecuta desde terminal:
```powershell
C:\xampp\php\php.exe C:\xampp\htdocs\test_mongodb.php
```

**Resultado esperado**:
```
✅ Conexión exitosa a MongoDB

Bases de datos disponibles:
- admin
- config
- local
```

---

## 📊 RESUMEN DE INSTALACIÓN

| Componente | Versión | Ubicación | Estado |
|------------|---------|-----------|--------|
| MongoDB Server | 7.0.x | `C:\Program Files\MongoDB\` | ⏳ Pendiente |
| PHP MongoDB Extension | 1.19.4 | `C:\xampp\php\ext\php_mongodb.dll` | ⏳ Pendiente |
| Composer | 2.x | Sistema (PATH) | ⏳ Pendiente |
| MongoDB PHP Library | ~1.x | `vendor/mongodb/mongodb/` | ⏳ Pendiente |
| MongoDB Compass | 1.x | Sistema | ⏳ Opcional |

---

## 🆘 SOLUCIÓN DE PROBLEMAS

### Problema 1: "Class 'MongoDB\Client' not found"

**Solución**: 
```php
// Asegúrate de incluir el autoloader de Composer
require_once __DIR__ . '/vendor/autoload.php';
```

### Problema 2: Extension mongodb not found

**Solución**:
1. Verifica que `php_mongodb.dll` esté en `C:\xampp\php\ext\`
2. Verifica que `extension=mongodb` esté en `php.ini` (sin punto y coma al inicio)
3. Reinicia Apache en XAMPP

### Problema 3: MongoDB Service no arranca

**Solución**:
```powershell
# Revisar logs
Get-Content "C:\Program Files\MongoDB\Server\7.0\log\mongod.log" -Tail 20

# Reiniciar servicio
Restart-Service MongoDB
```

### Problema 4: Composer no se reconoce

**Solución**:
- Cierra y abre PowerShell de nuevo
- O usa la ruta completa: `C:\ProgramData\ComposerSetup\bin\composer.bat`

---

## 📚 RECURSOS ADICIONALES

- **Documentación MongoDB PHP**: https://www.mongodb.com/docs/php-library/current/
- **Tutorial MongoDB**: https://www.mongodb.com/docs/manual/tutorial/getting-started/
- **PECL MongoDB Extension**: https://www.php.net/manual/en/set.mongodb.php

---

## 🎯 PRÓXIMOS PASOS

Una vez completada la instalación:

1. ✅ Verificar que todo funciona con `test_mongodb.php`
2. 🔄 Convertir modelos PHP de MySQL a MongoDB
3. 📝 Crear estructura de colecciones
4. 🔧 Adaptar vistas y controladores
5. 📊 Migrar datos de prueba

---

**¿Listo para continuar?** Una vez instalado todo, avísame y comenzamos con la conversión del proyecto. 🚀
