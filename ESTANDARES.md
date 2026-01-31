# 📐 Estándares de Código - Ranchenato

## 🎯 Objetivo

Este documento establece las convenciones y mejores prácticas para mantener un código consistente, legible y mantenible en el proyecto Ranchenato.

---

## 📝 Convenciones de Nomenclatura

### 1. Variables y Campos de Base de Datos

**Formato:** PascalCase con prefijos de 3 letras

```php
// ✅ CORRECTO
$NomUsu = "Juan";
$CorUsu = "juan@example.com";
$CodPro = 15;

// ❌ INCORRECTO
$nombre_usuario = "Juan";
$correoUsuario = "juan@example.com";
$codigoProducto = 15;
```

**Prefijos estándar:**

| Prefijo | Significado | Ejemplo |
|---------|-------------|---------|
| Cod | Código/ID | `CodUsu`, `CodPro` |
| Nom | Nombre | `NomUsu`, `NomPro` |
| Ape | Apellido | `ApeUsu`, `ApeEmp` |
| Cor | Correo | `CorUsu` |
| Con | Contraseña/Contacto | `ConUsu`, `ConEmp` |
| Tel | Teléfono | `TelUsu`, `TelEmp` |
| Dir | Dirección | `DirEmp`, `DirDom` |
| Est | Estado | `EstUsu`, `EstPed` |
| Fec | Fecha | `FecPed` |
| Tot | Total | `TotPed` |
| Pre | Precio | `PrePro` |
| Sto | Stock | `StoPro` |
| Des | Descripción | `DesPro`, `DesDom` |
| Cat | Categoría | `CatPro` |
| Doc | Documento | `DocEmp` |

**Sufijos por entidad:**

| Sufijo | Entidad | Ejemplo |
|--------|---------|---------|
| Usu | Usuario | `CodUsu`, `NomUsu` |
| Emp | Empleado | `CodEmp`, `NomEmp` |
| Pro | Producto | `CodPro`, `NomPro` |
| Ped | Pedido | `CodPed`, `FecPed` |
| Dom | Domicilio | `CodDom`, `EstDom` |
| Rol | Rol | `CodRol`, `NomRol` |

### 2. Archivos PHP

**Vistas:** minúsculas, descriptivas, sin guiones bajos

```
✅ usuario.php
✅ productos.php
✅ home_admin.php

❌ Usuario.php
❌ gestion-productos.php
```

**Controladores:** verbo + guión bajo + entidad

```
✅ editar_usuario.php
✅ actualizar_producto.php
✅ eliminar_pedido.php

❌ usuarioEdit.php
❌ ProductoUpdate.php
```

### 3. Funciones y Métodos

**Formato:** camelCase descriptivo

```php
// ✅ CORRECTO
function validarCredenciales($correo, $password) { }
function obtenerPedidosPorUsuario($codUsu) { }

// ❌ INCORRECTO
function validar() { }  // Poco descriptivo
function ObtenerPedidos() { }  // PascalCase en funciones
```

### 4. Clases (si se implementan en el futuro)

**Formato:** PascalCase, singular

```php
// ✅ CORRECTO
class Usuario { }
class GestorProductos { }

// ❌ INCORRECTO
class usuarios { }
class gestor_productos { }
```

### 5. Constantes

**Formato:** MAYÚSCULAS con guiones bajos

```php
// ✅ CORRECTO
define('DB_HOST', 'localhost');
define('MAX_INTENTOS_LOGIN', 3);

// ❌ INCORRECTO
define('dbHost', 'localhost');
define('MaxIntentosLogin', 3);
```

---

## 🏗️ Estructura de Archivos PHP

### Plantilla Estándar para Vistas

```php
<?php
session_start();

// ============================================
// VALIDACIÓN DE SESIÓN
// ============================================
if (!isset($_SESSION["CodUsu"])) {
    header("Location: login.php");
    exit();
}

// ============================================
// CONEXIÓN A BASE DE DATOS
// ============================================
include '../Modelo/db_connection.php';

// ============================================
// OBTENER DATOS DE SESIÓN
// ============================================
$CodUsu = $_SESSION["CodUsu"];
$sql = "SELECT CorUsu FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();
$stmt->bind_result($usuario);
$stmt->fetch();
$stmt->close();

// ============================================
// LÓGICA DE NEGOCIO
// ============================================
// Procesar formularios, consultas, etc.

// ============================================
// CERRAR CONEXIÓN (opcional)
// ============================================
// $conn->close(); // Solo si no se usa más adelante
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Título de la Página</title>
    <style>
        /* Estilos CSS */
    </style>
</head>
<body>
    <!-- Contenido HTML -->
</body>
</html>
```

### Plantilla Estándar para Controladores

```php
<?php
// ============================================
// CONTROLADOR: [Nombre del Controlador]
// Descripción: [Qué hace este controlador]
// ============================================

// Incluir conexión
include '../Modelo/db_connection.php';

// Validar método de solicitud
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Validar datos recibidos
    if (isset($_POST['campo_requerido'])) {
        
        // Sanitizar entradas
        $campo = trim($_POST['campo_requerido']);
        
        // Validaciones adicionales
        if (!empty($campo)) {
            
            // Prepared Statement
            $sql = "UPDATE tabla SET campo = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $campo, $id);
            
            // Ejecutar
            if ($stmt->execute()) {
                // Éxito
                header("Location: ../Vistas/vista_destino.php");
                exit();
            } else {
                // Error
                echo "Error: " . $conn->error;
            }
            
            $stmt->close();
        } else {
            echo "Error: Campo requerido vacío";
        }
    } else {
        echo "Error: Datos incompletos";
    }
} else {
    // Método no permitido
    header("Location: ../Vistas/vista_destino.php");
    exit();
}

$conn->close();
?>
```

---

## 🗄️ Consultas SQL y Base de Datos

### Regla de Oro: SIEMPRE usar Prepared Statements

```php
// ✅ CORRECTO - Prepared Statement
$sql = "SELECT * FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();
$result = $stmt->get_result();

// ❌ INCORRECTO - Vulnerable a inyección SQL
$sql = "SELECT * FROM usuario WHERE CodUsu = $CodUsu";
$result = $conn->query($sql);
```

### Tipos de Parámetros en bind_param()

| Tipo | Descripción | Ejemplo |
|------|-------------|---------|
| `i` | Integer (entero) | `$stmt->bind_param("i", $id);` |
| `s` | String (cadena) | `$stmt->bind_param("s", $nombre);` |
| `d` | Double (decimal) | `$stmt->bind_param("d", $precio);` |
| `b` | Blob (binario) | `$stmt->bind_param("b", $imagen);` |

**Múltiples parámetros:**

```php
$stmt->bind_param("sssi", $nombre, $apellido, $correo, $codRol);
//                  ||||
//                  |||└─ Integer
//                  ||└── String
//                  |└─── String
//                  └──── String
```

### Patrones de Consultas Comunes

**SELECT:**

```php
// Consulta simple
$sql = "SELECT CodUsu, NomUsu, CorUsu FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $CodUsu);
$stmt->execute();
$stmt->bind_result($cod, $nombre, $correo);
$stmt->fetch();
$stmt->close();
```

**INSERT:**

```php
$sql = "INSERT INTO usuario (NomUsu, ApeUsu, CorUsu, ConUsu, CodRol) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $nombre, $apellido, $correo, $password, $rol);

if ($stmt->execute()) {
    $ultimo_id = $stmt->insert_id;
    echo "Registro creado con ID: $ultimo_id";
}
$stmt->close();
```

**UPDATE:**

```php
$sql = "UPDATE usuario SET NomUsu = ?, CorUsu = ? WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $nombre, $correo, $id);
$stmt->execute();
$filas_afectadas = $stmt->affected_rows;
$stmt->close();
```

**DELETE:**

```php
$sql = "DELETE FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
```

---

## 🎨 Estándares de CSS

### Estructura de Estilos

```css
/* ============================================
   VARIABLES Y CONFIGURACIÓN GENERAL
   ============================================ */
body {
    margin: 10px;
    font-family: 'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
    background: #1A120D;
}

/* ============================================
   HEADER Y NAVEGACIÓN
   ============================================ */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 10px;
}

.logo {
    display: flex;
    align-items: center;
    margin-right: 10px;
}

/* ============================================
   CONTENIDO PRINCIPAL
   ============================================ */
.container {
    display: flex;
    min-height: 100vh;
}

/* ============================================
   COMPONENTES REUTILIZABLES
   ============================================ */
.boton {
    width: 30%;
    background: transparent;
    border-radius: 10px;
    padding: 10px;
    border: 1px solid white;
    color: white;
    transition: all 0.3s ease;
}

.boton:hover {
    filter: opacity(50%);
}
```

### Paleta de Colores

```css
/* Colores corporativos */
:root {
    --color-oscuro-principal: #1A120D;
    --color-oscuro-secundario: #540F17;
    --color-claro-principal: #FDF5E5;
    --color-claro-secundario: #DFCFC7;
    --color-acento: #333;
    --color-hover: #444;
}

/* Uso */
.sidebar {
    background-color: var(--color-oscuro-principal);
}
```

### Nomenclatura de Clases

**BEM simplificado:**

```css
/* Bloque */
.sidebar { }

/* Elemento */
.sidebar__header { }

/* Modificador */
.sidebar--collapsed { }

/* En este proyecto se usa nomenclatura descriptiva simple */
.link { }
.link:hover { }
.link2 { }
.table-links { }
```

### Transiciones y Animaciones

```css
/* Transiciones suaves */
.elemento {
    transition: all 0.3s ease;
}

/* Hover con transformación */
.boton:hover {
    transform: translateY(-5px);
    background-color: #444;
}
```

---

## 🔒 Seguridad y Validación

### 1. Validación de Entradas

```php
// Validar email
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "Correo inválido";
    exit();
}

// Validar longitud
if (strlen($nombre) < 2 || strlen($nombre) > 100) {
    echo "Nombre debe tener entre 2 y 100 caracteres";
    exit();
}

// Validar numérico
if (!is_numeric($precio) || $precio < 0) {
    echo "Precio inválido";
    exit();
}

// Sanitizar entrada
$nombre = trim($_POST['nombre']);
$nombre = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
```

### 2. Manejo de Contraseñas (PENDIENTE DE IMPLEMENTAR)

```php
// ⚠️ ACTUAL (INSEGURO)
$password = $_POST['password'];
$sql = "INSERT INTO usuario (ConUsu) VALUES ('$password')";

// ✅ CORRECTO (DEBE IMPLEMENTARSE)
$password = $_POST['password'];
$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO usuario (ConUsu) VALUES (?)";
$stmt->bind_param("s", $hash);

// Verificación
if (password_verify($password_ingresado, $hash_almacenado)) {
    // Contraseña correcta
}
```

### 3. Protección de Sesiones

```php
// Iniciar sesión de forma segura
session_start();

// Regenerar ID de sesión después del login
session_regenerate_id(true);

// Validar sesión en cada página protegida
if (!isset($_SESSION["CodUsu"])) {
    header("Location: login.php");
    exit();
}

// Timeout de sesión
if (isset($_SESSION['LAST_ACTIVITY']) && 
    (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();
```

### 4. Protección XSS

```php
// Al mostrar datos de usuario
echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');

// En HTML
<p><?php echo htmlspecialchars($comentario); ?></p>
```

---

## 📄 Documentación de Código

### Comentarios en PHP

```php
/**
 * Actualiza los datos de un usuario en la base de datos
 * 
 * @param int $codUsu Código del usuario
 * @param string $nombre Nombre del usuario
 * @param string $correo Correo electrónico
 * @return bool True si se actualizó correctamente
 */
function actualizarUsuario($codUsu, $nombre, $correo) {
    // Implementación
}

// Comentario de una sola línea para explicaciones breves

/* 
 * Comentario de múltiples líneas
 * para explicaciones más extensas
 */
```

### Secciones de Código

```php
// ============================================
// SECCIÓN PRINCIPAL
// ============================================

// Subsección importante
// ------------------------------------
```

---

## ✅ Checklist de Buenas Prácticas

### Antes de Commit

- [ ] Código usa prepared statements para SQL
- [ ] Variables tienen nombres descriptivos
- [ ] No hay contraseñas hardcodeadas
- [ ] Validación de entradas implementada
- [ ] Mensajes de error son informativos
- [ ] No hay código comentado innecesario
- [ ] Indentación consistente (4 espacios o 1 tab)
- [ ] Headers con `exit()` después de redirecciones
- [ ] Sesiones validadas en páginas protegidas
- [ ] No hay `echo` antes de `header()`

### Revisión de Código

```php
// ❌ EVITAR
if($_POST['user']){
$name=$_POST['user'];
$sql="SELECT * FROM users WHERE name='$name'";
echo"Usuario: ".$name;}

// ✅ CORRECTO
if (isset($_POST['usuario'])) {
    $nombre = trim($_POST['usuario']);
    
    if (!empty($nombre)) {
        $sql = "SELECT * FROM usuario WHERE NomUsu = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        
        echo "Usuario: " . htmlspecialchars($nombre);
    }
}
```

---

## 🚫 Anti-patrones a Evitar

### 1. SQL Injection

```php
// ❌ NUNCA HACER ESTO
$sql = "DELETE FROM usuario WHERE CodUsu = " . $_GET['id'];

// ✅ HACER ESTO
$sql = "DELETE FROM usuario WHERE CodUsu = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
```

### 2. Código Duplicado

```php
// ❌ EVITAR
// editar_usuario.php
$sql = "SELECT CorUsu FROM usuario WHERE CodUsu = ?";
// editar_producto.php
$sql = "SELECT CorUsu FROM usuario WHERE CodUsu = ?";

// ✅ MEJOR
// Crear función reutilizable
function obtenerUsuarioSesion($conn, $codUsu) {
    $sql = "SELECT CorUsu FROM usuario WHERE CodUsu = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $codUsu);
    $stmt->execute();
    $stmt->bind_result($usuario);
    $stmt->fetch();
    $stmt->close();
    return $usuario;
}
```

### 3. Magic Numbers

```php
// ❌ EVITAR
if ($CodRol == 2) {
    // Código de administrador
}

// ✅ MEJOR
define('ROL_CLIENTE', 1);
define('ROL_ADMINISTRADOR', 2);
define('ROL_EMPLEADO', 3);

if ($CodRol == ROL_ADMINISTRADOR) {
    // Código de administrador
}
```

---

## 📚 Recursos Adicionales

- [PHP The Right Way](https://phptherightway.com/)
- [PHP-FIG PSR Standards](https://www.php-fig.org/psr/)
- [OWASP PHP Security Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/PHP_Configuration_Cheat_Sheet.html)
- [MySQL Prepared Statements](https://dev.mysql.com/doc/refman/8.0/en/sql-prepared-statements.html)

---

**Última actualización:** Enero 2026  
**Versión:** 1.0
