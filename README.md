# 🍷 Ranchenato - Sistema de Gestión para Bar/Licorería

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

**Ranchenato** es un sistema web de gestión integral para bares y licorerías que permite administrar productos, pedidos, empleados, usuarios y servicios de domicilio. Cuenta con un panel administrativo completo basado en roles y un catálogo público de productos.

---

## 🚀 Inicio Rápido

### Requisitos Previos

- **PHP** 7.4 o superior
- **MySQL** 5.7+ o MariaDB 10.3+
- **Apache** 2.4+ (XAMPP/WAMP recomendado)
- Navegador web moderno

### Instalación en 5 Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/ainelesdiaz/Ranchenato.git
cd Ranchenato

# 2. Importar base de datos
mysql -u root -p < database/schema.sql

# 3. Configurar conexión (editar Modelo/db_connection.php)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "proyectobar";

# 4. Mover a directorio web
# Windows: C:\xampp\htdocs\Ranchenato
# Linux: /var/www/html/Ranchenato

# 5. Acceder al sistema
http://localhost/Ranchenato/
```

**Credenciales de Administrador:**
- 📧 Email: `admin@ranchenato.com`
- 🔑 Contraseña: `admin123`

> 📖 **Guía completa:** Consulta [INSTALACION.md](INSTALACION.md) para instrucciones detalladas

---

## ✨ Características Principales

| Módulo | Características |
|--------|----------------|
| 👤 **Usuarios** | Registro, Login, Gestión de perfiles, Control de roles |
| 🍾 **Productos** | CRUD completo, Categorías (Vinos, Whisky, Vodka, Ron, Tequila), Stock |
| 📦 **Pedidos** | Registro, Seguimiento de estados, Historial |
| 🚚 **Domicilios** | Asignación de entregas, Seguimiento en tiempo real |
| 👔 **Empleados** | Gestión de personal, Asignación de roles |
| 🔐 **Seguridad** | Autenticación basada en sesiones, Control de acceso por roles |
| 🎨 **Interfaz** | Diseño moderno y responsivo, Experiencia de usuario intuitiva |

---

## 📂 Estructura del Proyecto

```
Ranchenato/
├── 📄 index.php              # Página principal (catálogo público)
├── 📁 Modelo/                # Capa de Modelo (MVC)
│   └── db_connection.php     # Configuración de BD
├── 📁 Vistas/                # Capa de Vista (MVC)
│   ├── login.php             # Autenticación
│   ├── register.php          # Registro de usuarios
│   ├── home_admin.php        # Panel administrativo
│   ├── usuario.php           # Gestión de usuarios
│   ├── productos.php         # Gestión de productos
│   ├── pedidos.php           # Gestión de pedidos
│   ├── empleados.php         # Gestión de empleados
│   ├── roles.php             # Gestión de roles
│   ├── domicilio.php         # Gestión de domicilios
│   └── Imagenes/             # Recursos gráficos
└── 📁 Controlador/           # Capa de Controlador (MVC)
    ├── logout.php
    ├── micuenta.php
    ├── editar_*.php
    ├── actualizar_*.php
    └── eliminar_*.php
```

> 🏗️ **Arquitectura:** El proyecto sigue el patrón **MVC (Modelo-Vista-Controlador)**. Ver [arquitectura detallada](#arquitectura)

---

## 🛠️ Stack Tecnológico

| Componente | Tecnología |
|------------|-----------|
| **Backend** | PHP 7.4+ |
| **Base de Datos** | MySQL 5.7+ / MariaDB 10.3+ |
| **Servidor Web** | Apache 2.4+ |
| **Frontend** | HTML5, CSS3, JavaScript (Vanilla) |
| **Arquitectura** | MVC (Modelo-Vista-Controlador) |
| **Seguridad** | PHP Sessions, Prepared Statements |

---

## 📊 Arquitectura

### Patrón MVC Implementado

```
┌──────────────┐
│   NAVEGADOR  │ ← Usuario interactúa
└──────┬───────┘
       │
       ▼
┌─────────────────────────────┐
│   VISTAS (Vistas/)          │ ← Presentación
│   - HTML/CSS                │
│   - Formularios             │
└──────────┬──────────────────┘
           │
           ▼
┌─────────────────────────────┐
│   CONTROLADORES             │ ← Lógica de negocio
│   (Controlador/)            │
│   - Procesamiento           │
│   - Validaciones            │
└──────────┬──────────────────┘
           │
           ▼
┌─────────────────────────────┐
│   MODELO (Modelo/)          │ ← Acceso a datos
│   - db_connection.php       │
└──────────┬──────────────────┘
           │
           ▼
┌─────────────────────────────┐
│   BASE DE DATOS (MySQL)     │
│   - usuario, producto       │
│   - pedido, empleado        │
│   - rol, domicilio          │
└─────────────────────────────┘
```

---

## 📚 Documentación

| Documento | Descripción |
|-----------|-------------|
| 📖 [INSTALACION.md](INSTALACION.md) | Guía completa de instalación y configuración |
| 🗄️ [MODELO_BD.md](MODELO_BD.md) | Esquema de base de datos, tablas y relaciones |
| 📐 [ESTANDARES.md](ESTANDARES.md) | Convenciones de código y mejores prácticas |
| 📋 [REQUISITOS.md](REQUISITOS.md) | Requisitos funcionales, no funcionales y casos de uso |

---

## 🔐 Roles y Permisos

| Rol | CodRol | Permisos |
|-----|--------|----------|
| 👤 **Cliente** | 1 | Ver catálogo, Gestionar cuenta propia |
| 👨‍💼 **Administrador** | 2 | Acceso completo al sistema |
| 👔 **Empleado** | 3 | Gestionar domicilios asignados |

---

## 🗄️ Base de Datos

### Entidades Principales

- **usuario** - Información de usuarios del sistema
- **rol** - Roles y permisos
- **empleado** - Personal de la empresa
- **producto** - Catálogo de productos (licores)
- **pedido** - Pedidos de clientes
- **domicilio** - Entregas a domicilio

> 📊 **Modelo completo:** Consulta [MODELO_BD.md](MODELO_BD.md) para ver el diagrama ER y scripts SQL

### Script de Creación Rápida

```sql
CREATE DATABASE proyectobar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- Ver MODELO_BD.md para el script completo
```

---

## 🎨 Características de la Interfaz

- ✅ **Diseño Moderno:** Interfaz limpia y profesional
- ✅ **Paleta Corporativa:** Tonos oscuros (#1A120D, #540F17) y claros (#FDF5E5, #DFCFC7)
- ✅ **Transiciones Suaves:** Efectos hover y animaciones fluidas
- ✅ **Navegación Intuitiva:** Panel lateral en área administrativa
- ✅ **Formularios Claros:** Validación y mensajes de error descriptivos

---

## 📝 Estándares de Código

### Nomenclatura

```php
// Variables y campos de BD: PascalCase con prefijos de 3 letras
$CodUsu = 1;           // Código de Usuario
$NomUsu = "Juan";      // Nombre de Usuario
$CorUsu = "email";     // Correo de Usuario

// Archivos: minúsculas con guión bajo
editar_usuario.php
actualizar_producto.php
```

### Consultas SQL Seguras

```php
// ✅ CORRECTO - Prepared Statement
$sql = "SELECT * FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();

// ❌ INCORRECTO - Vulnerable
$sql = "SELECT * FROM usuario WHERE CodUsu = $CodUsu";
```

> 📐 **Guía completa:** Ver [ESTANDARES.md](ESTANDARES.md) para todas las convenciones

---

### Código de Conducta

- Seguir los estándares de código establecidos
- Documentar nuevas características
- Escribir código limpio y comentado
- Probar antes de hacer commit

---

## 👥 Autores

**Desarrollado por:** Aineles Diaz - Luyer Perez  
**Versión:** 1.0.0  
**Fecha:** Septiembre 2024  