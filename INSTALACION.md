# 🚀 Guía de Instalación y Configuración - Ranchenato

## 📋 Tabla de Contenidos

1. [Requisitos del Sistema](#requisitos-del-sistema)
2. [Instalación en Windows (XAMPP)](#instalación-en-windows-xampp)
3. [Instalación en Linux (LAMP)](#instalación-en-linux-lamp)
4. [Configuración de la Base de Datos](#configuración-de-la-base-de-datos)
5. [Configuración del Proyecto](#configuración-del-proyecto)
6. [Verificación de la Instalación](#verificación-de-la-instalación)
7. [Solución de Problemas](#solución-de-problemas)
8. [Configuración para Producción](#configuración-para-producción)

---

## 📦 Requisitos del Sistema

### Requisitos Mínimos

| Componente | Versión Mínima | Recomendado |
|------------|----------------|-------------|
| **PHP** | 7.4 | 8.0+ |
| **MySQL** | 5.7 | 8.0+ |
| **Apache** | 2.4 | 2.4.54+ |
| **RAM** | 512 MB | 2 GB |
| **Espacio en Disco** | 100 MB | 500 MB |
| **Navegador** | Chrome 90+ | Chrome/Firefox última versión |

### Extensiones de PHP Requeridas

```ini
extension=mysqli
extension=pdo_mysql
extension=mbstring
extension=session
```

---

## 💻 Instalación en Windows (XAMPP)

### Paso 1: Descargar e Instalar XAMPP

1. **Descargar XAMPP** desde [https://www.apachefriends.org](https://www.apachefriends.org)
   - Versión recomendada: 8.0.x o superior

2. **Ejecutar el instalador**
   ```
   xampp-windows-x64-8.0.x-installer.exe
   ```

3. **Seleccionar componentes:**
   - ☑ Apache
   - ☑ MySQL
   - ☑ PHP
   - ☑ phpMyAdmin

4. **Directorio de instalación por defecto:**
   ```
   C:\xampp
   ```

### Paso 2: Iniciar Servicios

1. Abrir **XAMPP Control Panel**
2. Hacer clic en **Start** para:
   - Apache
   - MySQL

3. Verificar que los puertos estén disponibles:
   - Apache: `80` y `443`
   - MySQL: `3306`

**Solución si el puerto 80 está ocupado:**
```bash
# Cambiar puerto de Apache
# Editar: C:\xampp\apache\conf\httpd.conf
# Buscar: Listen 80
# Cambiar a: Listen 8080
```

### Paso 3: Descargar el Proyecto

**Opción A: Clonar desde Git**
```bash
cd C:\xampp\htdocs
git clone <url-del-repositorio> Ranchenato
```

**Opción B: Descarga Manual**
1. Descargar el archivo ZIP del proyecto
2. Extraer en `C:\xampp\htdocs\Ranchenato`

### Paso 4: Estructura de Directorios

Verificar que la estructura sea:
```
C:\xampp\htdocs\Ranchenato\
├── index.php
├── Modelo\
├── Vistas\
├── Controlador\
└── README.md
```

---

## 🐧 Instalación en Linux (LAMP)

### Paso 1: Instalar LAMP Stack

#### En Ubuntu/Debian:

```bash
# Actualizar repositorios
sudo apt update

# Instalar Apache
sudo apt install apache2 -y

# Instalar MySQL
sudo apt install mysql-server -y

# Instalar PHP y extensiones
sudo apt install php libapache2-mod-php php-mysql php-mbstring -y

# Verificar instalación
php -v
mysql --version
apache2 -v
```

#### En CentOS/RHEL:

```bash
# Instalar Apache
sudo yum install httpd -y

# Instalar MySQL
sudo yum install mysql-server -y

# Instalar PHP
sudo yum install php php-mysql php-mbstring -y

# Iniciar servicios
sudo systemctl start httpd
sudo systemctl start mysqld
sudo systemctl enable httpd
sudo systemctl enable mysqld
```

### Paso 2: Configurar Apache

```bash
# Habilitar mod_rewrite
sudo a2enmod rewrite

# Reiniciar Apache
sudo systemctl restart apache2
```

### Paso 3: Descargar el Proyecto

```bash
# Ir al directorio web
cd /var/www/html

# Clonar proyecto
sudo git clone <url-del-repositorio> Ranchenato

# Dar permisos
sudo chown -R www-data:www-data Ranchenato
sudo chmod -R 755 Ranchenato
```

---

## 🗄️ Configuración de la Base de Datos

### Método 1: Usando phpMyAdmin (Recomendado para principiantes)

1. **Acceder a phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Crear la base de datos:**
   - Clic en "Nueva" en el panel izquierdo
   - Nombre: `proyectobar`
   - Cotejamiento: `utf8mb4_unicode_ci`
   - Clic en "Crear"

3. **Importar estructura:**
   - Seleccionar base de datos `proyectobar`
   - Pestaña "SQL"
   - Copiar y ejecutar el siguiente script:

```sql
-- Tabla ROL
CREATE TABLE rol (
    CodRol INT AUTO_INCREMENT PRIMARY KEY,
    NomRol VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla USUARIO
CREATE TABLE usuario (
    CodUsu INT AUTO_INCREMENT PRIMARY KEY,
    NomUsu VARCHAR(100) NOT NULL,
    ApeUsu VARCHAR(100) NOT NULL,
    TelUsu VARCHAR(20),
    CorUsu VARCHAR(100) UNIQUE NOT NULL,
    ConUsu VARCHAR(255) NOT NULL,
    EstUsu VARCHAR(20) DEFAULT 'Activo',
    CodRol INT,
    FOREIGN KEY (CodRol) REFERENCES rol(CodRol) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla EMPLEADO
CREATE TABLE empleado (
    CodEmp INT AUTO_INCREMENT PRIMARY KEY,
    DocEmp VARCHAR(20) UNIQUE NOT NULL,
    NomEmp VARCHAR(100) NOT NULL,
    ApeEmp VARCHAR(100) NOT NULL,
    DirEmp VARCHAR(255),
    TelEmp VARCHAR(20),
    ConEmp VARCHAR(255),
    CodRol INT,
    FOREIGN KEY (CodRol) REFERENCES rol(CodRol) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla PRODUCTO
CREATE TABLE Producto (
    CodPro INT AUTO_INCREMENT PRIMARY KEY,
    CatPro VARCHAR(50),
    NomPro VARCHAR(100) NOT NULL,
    DesPro TEXT,
    PrePro DECIMAL(10,2),
    StoPro INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla PEDIDO
CREATE TABLE Pedido (
    CodPed INT AUTO_INCREMENT PRIMARY KEY,
    FecPed DATE NOT NULL,
    TotPed DECIMAL(10,2),
    EstPed VARCHAR(50),
    CodUsu INT,
    FOREIGN KEY (CodUsu) REFERENCES usuario(CodUsu) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla DOMICILIO
CREATE TABLE domicilio (
    CodDom INT AUTO_INCREMENT PRIMARY KEY,
    EstDom VARCHAR(50),
    DesDom TEXT,
    DirDom VARCHAR(255),
    CodPed INT,
    CodEmp INT,
    FOREIGN KEY (CodPed) REFERENCES Pedido(CodPed) ON DELETE CASCADE,
    FOREIGN KEY (CodEmp) REFERENCES empleado(CodEmp) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos iniciales
INSERT INTO rol (NomRol) VALUES 
('Cliente'),
('Administrador'),
('Empleado');

-- Usuario administrador por defecto
-- Email: admin@ranchenato.com
-- Contraseña: admin123
INSERT INTO usuario (NomUsu, ApeUsu, TelUsu, CorUsu, ConUsu, EstUsu, CodRol) 
VALUES ('Admin', 'Sistema', '0000000000', 'admin@ranchenato.com', 'admin123', 'Activo', 2);

-- Datos de ejemplo para productos
INSERT INTO Producto (CatPro, NomPro, DesPro, PrePro, StoPro) VALUES
('Vinos', 'Vino Tinto Reserva', 'Vino tinto de excelente calidad', 45000.00, 50),
('Whisky', 'Whisky Escocés 12 años', 'Whisky añejado 12 años', 120000.00, 30),
('Vodka', 'Vodka Premium', 'Vodka destilado 5 veces', 60000.00, 40),
('Ron', 'Ron Añejo 7 años', 'Ron caribeño añejo', 75000.00, 35),
('Tequila', 'Tequila Reposado', 'Tequila 100% agave', 85000.00, 25);
```

### Método 2: Usando Línea de Comandos MySQL

```bash
# Acceder a MySQL
mysql -u root -p

# Crear base de datos
CREATE DATABASE proyectobar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Usar la base de datos
USE proyectobar;

# Importar desde archivo SQL (si tienes un archivo)
SOURCE /ruta/al/archivo/esquema.sql;

# O copiar y pegar las consultas del Método 1
```

---

## ⚙️ Configuración del Proyecto

### 1. Configurar Conexión a Base de Datos

Editar el archivo: `Modelo/db_connection.php`

```php
<?php
// Configuración de conexión a MySQL
$servername = "localhost";     // Host de la base de datos
$username = "root";            // Usuario de MySQL
$password = "";                // Contraseña (vacío en XAMPP por defecto)
$dbname = "proyectobar";       // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Establecer charset para evitar problemas con caracteres especiales
$conn->set_charset("utf8mb4");
    
// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
```

### 2. Configurar PHP (Opcional)

Editar `php.ini` para optimización:

**Windows (XAMPP):** `C:\xampp\php\php.ini`  
**Linux:** `/etc/php/8.0/apache2/php.ini`

```ini
# Configuraciones recomendadas
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 60
memory_limit = 256M
display_errors = Off          # En producción
error_reporting = E_ALL       # En desarrollo

# Zona horaria
date.timezone = America/Bogota
```

**Reiniciar Apache después de cambios:**
```bash
# Windows (XAMPP)
Desde XAMPP Control Panel: Stop → Start

# Linux
sudo systemctl restart apache2
```

### 3. Permisos de Archivos (Linux)

```bash
# Dar permisos al directorio de imágenes
sudo chmod -R 755 /var/www/html/Ranchenato/Vistas/Imagenes

# Propietario del servidor web
sudo chown -R www-data:www-data /var/www/html/Ranchenato
```

---

## ✅ Verificación de la Instalación

### Paso 1: Verificar Apache y PHP

**Crear archivo de prueba:** `C:\xampp\htdocs\test.php`

```php
<?php
phpinfo();
?>
```

**Acceder a:**
```
http://localhost/test.php
```

Deberías ver la información de PHP.

### Paso 2: Verificar Conexión a Base de Datos

**Crear archivo:** `C:\xampp\htdocs\Ranchenato\test_db.php`

```php
<?php
include 'Modelo/db_connection.php';

if ($conn->ping()) {
    echo "✅ Conexión exitosa a la base de datos!";
    echo "<br>Base de datos: " . $dbname;
} else {
    echo "❌ Error de conexión: " . $conn->error;
}

$conn->close();
?>
```

**Acceder a:**
```
http://localhost/Ranchenato/test_db.php
```

### Paso 3: Acceder al Sistema

**Página Principal:**
```
http://localhost/Ranchenato/
```

**Panel de Login:**
```
http://localhost/Ranchenato/Vistas/login.php
```

**Credenciales de Administrador:**
- **Email:** `admin@ranchenato.com`
- **Contraseña:** `admin123`

### Paso 4: Lista de Verificación

- [ ] Servidor Apache está corriendo
- [ ] MySQL está corriendo
- [ ] Base de datos `proyectobar` creada
- [ ] Tablas creadas correctamente
- [ ] Usuario admin existe en la BD
- [ ] Archivo `db_connection.php` configurado
- [ ] Página principal carga sin errores
- [ ] Login funciona correctamente
- [ ] Panel administrativo es accesible

---

## 🔧 Solución de Problemas

### Problema 1: "Error al conectar a la base de datos"

**Causa:** Credenciales incorrectas o MySQL no está corriendo

**Solución:**
```bash
# Verificar estado de MySQL
# Windows (XAMPP)
Verificar en XAMPP Control Panel

# Linux
sudo systemctl status mysql
sudo systemctl start mysql

# Verificar credenciales en db_connection.php
# Usuario y contraseña deben coincidir con MySQL
```

### Problema 2: "404 Not Found"

**Causa:** Ruta incorrecta o Apache no está corriendo

**Solución:**
```bash
# Verificar que Apache esté corriendo
# Verificar ruta del proyecto
# Windows: C:\xampp\htdocs\Ranchenato
# Linux: /var/www/html/Ranchenato

# Acceder correctamente:
http://localhost/Ranchenato/   (no solo localhost)
```

### Problema 3: "Warning: mysqli::__construct(): (HY000/1045)"

**Causa:** Contraseña de MySQL incorrecta

**Solución:**
```bash
# Resetear contraseña de MySQL en XAMPP
# Por defecto, usuario 'root' sin contraseña

# En db_connection.php:
$username = "root";
$password = "";  # Vacío en XAMPP
```

### Problema 4: Imágenes no cargan

**Causa:** Rutas incorrectas o permisos

**Solución:**
```bash
# Verificar que existen las imágenes en:
Vistas/Imagenes/

# Verificar rutas en index.php:
src="./Vistas/Imagenes/logofinal.jpg"

# Linux: dar permisos
sudo chmod -R 755 Vistas/Imagenes/
```

### Problema 5: "Cannot modify header information"

**Causa:** Output enviado antes de `header()`

**Solución:**
```php
// Asegurar que no haya espacios o texto antes de <?php
// Archivo debe empezar exactamente con <?php (sin espacios)

// Verificar que no haya echo antes de:
header("Location: ...");
exit();
```

### Problema 6: Errores de caracteres (áéíóú, ñ)

**Causa:** Charset incorrecto

**Solución:**
```php
// En db_connection.php, agregar:
$conn->set_charset("utf8mb4");

// En HTML:
<meta charset="UTF-8">
```

---

## 🔐 Configuración para Producción

### 1. Seguridad de Base de Datos

```sql
-- Crear usuario específico para la aplicación
CREATE USER 'ranchenato_user'@'localhost' IDENTIFIED BY 'contraseña_segura_aqui';

-- Dar permisos solo a la BD del proyecto
GRANT SELECT, INSERT, UPDATE, DELETE ON proyectobar.* TO 'ranchenato_user'@'localhost';

-- Aplicar cambios
FLUSH PRIVILEGES;
```

**Actualizar `db_connection.php`:**
```php
$username = "ranchenato_user";
$password = "contraseña_segura_aqui";
```

### 2. Configuración de PHP para Producción

```ini
# php.ini para producción
display_errors = Off
display_startup_errors = Off
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
log_errors = On
error_log = /var/log/php/error.log
```

### 3. HTTPS (SSL)

```bash
# Habilitar módulo SSL en Apache
sudo a2enmod ssl

# Crear certificado (autofirmado para pruebas)
sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout /etc/ssl/private/ranchenato.key \
  -out /etc/ssl/certs/ranchenato.crt

# Configurar VirtualHost SSL en Apache
# /etc/apache2/sites-available/ranchenato-ssl.conf
```

### 4. Backup Automático

```bash
# Script de backup diario (Linux)
#!/bin/bash
# backup_db.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/ranchenato"
DB_NAME="proyectobar"
DB_USER="root"
DB_PASS=""

mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/backup_$DATE.sql
find $BACKUP_DIR -type f -mtime +30 -delete  # Eliminar backups > 30 días
```

**Cron para ejecutar diariamente:**
```bash
crontab -e

# Agregar línea:
0 2 * * * /path/to/backup_db.sh
```

### 5. Optimización de Apache

```apache
# .htaccess en raíz del proyecto
# Habilitar compresión
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css text/javascript
</IfModule>

# Cache de imágenes
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
</IfModule>

# Protección de archivos sensibles
<Files "db_connection.php">
    Order allow,deny
    Deny from all
</Files>
```

---

## 📞 Soporte

Si encuentras problemas no listados aquí:

1. Revisar logs de Apache:
   - Windows: `C:\xampp\apache\logs\error.log`
   - Linux: `/var/log/apache2/error.log`

2. Revisar logs de PHP (si está habilitado)

3. Contactar soporte: [email de soporte]

---

**Última actualización:** Enero 2026
