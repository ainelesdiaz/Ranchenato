# 📊 Modelo de Base de Datos - Ranchenato

## Diagrama Entidad-Relación (ER)

```
┌─────────────────────┐
│        ROL          │
│─────────────────────│
│ PK CodRol (INT)     │
│    NomRol (VARCHAR) │
└──────────┬──────────┘
           │
           │ 1:N
           │
    ┌──────┴──────┬───────────────────────────┐
    │             │                           │
    │             │                           │
    ▼             ▼                           ▼
┌─────────────┐ ┌──────────────┐  ┌────────────────────┐
│  USUARIO    │ │  EMPLEADO    │  │                    │
│─────────────│ │──────────────│  │                    │
│PK CodUsu    │ │PK CodEmp     │  │                    │
│  NomUsu     │ │  DocEmp      │  │                    │
│  ApeUsu     │ │  NomEmp      │  │                    │
│  TelUsu     │ │  ApeEmp      │  │                    │
│  CorUsu     │ │  DirEmp      │  │                    │
│  ConUsu     │ │  TelEmp      │  │                    │
│  EstUsu     │ │  ConEmp      │  │                    │
│FK CodRol    │ │FK CodRol     │  │                    │
└──────┬──────┘ └──────┬───────┘  │                    │
       │               │           │                    │
       │ 1:N           │           │                    │
       │               │           │                    │
       ▼               │           │                    │
┌──────────────┐       │           │                    │
│   PEDIDO     │       │           │                    │
│──────────────│       │           │                    │
│PK CodPed     │       │ N:1       │                    │
│  FecPed      │       │           │                    │
│  TotPed      │       │           │                    │
│  EstPed      │       │           │                    │
│FK CodUsu     │       │           │                    │
└──────┬───────┘       │           │                    │
       │               │           │                    │
       │ 1:N           │           │                    │
       │               │           │                    │
       ▼               ▼           │                    │
┌─────────────────────────┐        │                    │
│     DOMICILIO           │        │                    │
│─────────────────────────│        │                    │
│PK CodDom                │        │                    │
│  EstDom                 │        │                    │
│  DesDom                 │        │                    │
│  DirDom                 │        │                    │
│FK CodPed                │        │                    │
│FK CodEmp                │        │                    │
└─────────────────────────┘        │                    │
                                   │                    │
┌──────────────────────────────────┴────────────────────┘
│
│
▼
┌──────────────────┐
│    PRODUCTO      │
│──────────────────│
│PK CodPro         │
│  CatPro          │
│  NomPro          │
│  DesPro          │
│  PrePro          │
│  StoPro          │
└──────────────────┘
```

---

## 📋 Diccionario de Datos

### Tabla: `rol`
**Descripción:** Almacena los diferentes roles del sistema (Cliente, Administrador, Empleado)

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodRol | INT | PK, AUTO_INCREMENT | Código único del rol |
| NomRol | VARCHAR(50) | NOT NULL | Nombre del rol |

**Ejemplo de datos:**
```sql
(1, 'Cliente')
(2, 'Administrador')
(3, 'Empleado')
```

---

### Tabla: `usuario`
**Descripción:** Almacena la información de los usuarios del sistema

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodUsu | INT | PK, AUTO_INCREMENT | Código único del usuario |
| NomUsu | VARCHAR(100) | NOT NULL | Nombre del usuario |
| ApeUsu | VARCHAR(100) | NOT NULL | Apellido del usuario |
| TelUsu | VARCHAR(20) | NULL | Teléfono del usuario |
| CorUsu | VARCHAR(100) | UNIQUE, NOT NULL | Correo electrónico |
| ConUsu | VARCHAR(255) | NOT NULL | Contraseña (actualmente sin cifrar) |
| EstUsu | VARCHAR(20) | DEFAULT 'Activo' | Estado: Activo/Inactivo |
| CodRol | INT | FK → rol(CodRol) | Rol asignado al usuario |

**Índices:**
- PRIMARY KEY (`CodUsu`)
- UNIQUE KEY (`CorUsu`)
- FOREIGN KEY (`CodRol`) REFERENCES `rol(CodRol)`

---

### Tabla: `empleado`
**Descripción:** Almacena la información de los empleados de la empresa

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodEmp | INT | PK, AUTO_INCREMENT | Código único del empleado |
| DocEmp | VARCHAR(20) | UNIQUE, NOT NULL | Documento de identidad |
| NomEmp | VARCHAR(100) | NOT NULL | Nombre del empleado |
| ApeEmp | VARCHAR(100) | NOT NULL | Apellido del empleado |
| DirEmp | VARCHAR(255) | NULL | Dirección de residencia |
| TelEmp | VARCHAR(20) | NULL | Teléfono de contacto |
| ConEmp | VARCHAR(255) | NULL | Contraseña/Contacto |
| CodRol | INT | FK → rol(CodRol) | Rol del empleado |

**Índices:**
- PRIMARY KEY (`CodEmp`)
- UNIQUE KEY (`DocEmp`)
- FOREIGN KEY (`CodRol`) REFERENCES `rol(CodRol)`

---

### Tabla: `Producto`
**Descripción:** Catálogo de productos disponibles (licores)

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodPro | INT | PK, AUTO_INCREMENT | Código único del producto |
| CatPro | VARCHAR(50) | NULL | Categoría (Vino, Whisky, Vodka, Ron, Tequila) |
| NomPro | VARCHAR(100) | NOT NULL | Nombre del producto |
| DesPro | TEXT | NULL | Descripción detallada |
| PrePro | DECIMAL(10,2) | NULL | Precio unitario |
| StoPro | INT | DEFAULT 0 | Stock disponible |

**Índices:**
- PRIMARY KEY (`CodPro`)

**Categorías válidas:**
- Vinos
- Whisky
- Vodka
- Ron
- Tequila

---

### Tabla: `Pedido`
**Descripción:** Registro de pedidos realizados por los clientes

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodPed | INT | PK, AUTO_INCREMENT | Código único del pedido |
| FecPed | DATE | NOT NULL | Fecha del pedido |
| TotPed | DECIMAL(10,2) | NULL | Total del pedido |
| EstPed | VARCHAR(50) | NULL | Estado: Pendiente/En proceso/Entregado/Cancelado |
| CodUsu | INT | FK → usuario(CodUsu) | Usuario que realizó el pedido |

**Índices:**
- PRIMARY KEY (`CodPed`)
- FOREIGN KEY (`CodUsu`) REFERENCES `usuario(CodUsu)`

**Estados válidos:**
- Pendiente
- En proceso
- Entregado
- Cancelado

---

### Tabla: `domicilio`
**Descripción:** Información de entregas a domicilio asociadas a pedidos

| Campo | Tipo | Restricciones | Descripción |
|-------|------|---------------|-------------|
| CodDom | INT | PK, AUTO_INCREMENT | Código único del domicilio |
| EstDom | VARCHAR(50) | NULL | Estado de la entrega |
| DesDom | TEXT | NULL | Descripción o notas adicionales |
| DirDom | VARCHAR(255) | NULL | Dirección de entrega |
| CodPed | INT | FK → Pedido(CodPed) | Pedido asociado |
| CodEmp | INT | FK → empleado(CodEmp) | Empleado asignado para entrega |

**Índices:**
- PRIMARY KEY (`CodDom`)
- FOREIGN KEY (`CodPed`) REFERENCES `Pedido(CodPed)`
- FOREIGN KEY (`CodEmp`) REFERENCES `empleado(CodEmp)`

**Estados válidos:**
- Asignado
- En camino
- Entregado
- Fallido

---

## 🔗 Relaciones entre Tablas

### 1. `rol` → `usuario` (1:N)
- Un rol puede tener muchos usuarios
- Un usuario pertenece a un solo rol

### 2. `rol` → `empleado` (1:N)
- Un rol puede tener muchos empleados
- Un empleado pertenece a un solo rol

### 3. `usuario` → `Pedido` (1:N)
- Un usuario puede realizar múltiples pedidos
- Un pedido pertenece a un solo usuario

### 4. `Pedido` → `domicilio` (1:N)
- Un pedido puede tener múltiples intentos de entrega
- Un domicilio está asociado a un solo pedido

### 5. `empleado` → `domicilio` (1:N)
- Un empleado puede manejar múltiples entregas
- Una entrega es asignada a un solo empleado

### 6. `Producto` (Independiente)
- No tiene relaciones directas
- Se podría extender con tabla intermedia `detalle_pedido` (pedido-producto)

---

## 📝 Script SQL Completo de Creación

```sql
-- Crear base de datos
CREATE DATABASE IF NOT EXISTS proyectobar 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE proyectobar;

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

-- Usuario administrador (contraseña: admin123)
INSERT INTO usuario (NomUsu, ApeUsu, TelUsu, CorUsu, ConUsu, EstUsu, CodRol) 
VALUES ('Admin', 'Sistema', '0000000000', 'admin@ranchenato.com', 'admin123', 'Activo', 2);
```

---

## 🔄 Posibles Mejoras del Modelo

### 1. Tabla intermedia `detalle_pedido`
Para relacionar pedidos con productos y cantidades:

```sql
CREATE TABLE detalle_pedido (
    CodDet INT AUTO_INCREMENT PRIMARY KEY,
    CodPed INT NOT NULL,
    CodPro INT NOT NULL,
    CantDet INT NOT NULL,
    PreDet DECIMAL(10,2),
    FOREIGN KEY (CodPed) REFERENCES Pedido(CodPed),
    FOREIGN KEY (CodPro) REFERENCES Producto(CodPro)
);
```

### 2. Tabla `auditoria`
Para registrar cambios importantes:

```sql
CREATE TABLE auditoria (
    CodAud INT AUTO_INCREMENT PRIMARY KEY,
    TipAud VARCHAR(50), -- INSERT, UPDATE, DELETE
    TabAud VARCHAR(50), -- Tabla afectada
    FecAud DATETIME DEFAULT CURRENT_TIMESTAMP,
    UsuAud INT,
    FOREIGN KEY (UsuAud) REFERENCES usuario(CodUsu)
);
```

### 3. Normalización de direcciones
Separar direcciones en tabla independiente para reutilización.

---

## 📊 Índices y Optimización

### Índices Recomendados

```sql
-- Índice para búsquedas por correo (login frecuente)
CREATE INDEX idx_usuario_correo ON usuario(CorUsu);

-- Índice para búsquedas de pedidos por fecha
CREATE INDEX idx_pedido_fecha ON Pedido(FecPed);

-- Índice para productos por categoría
CREATE INDEX idx_producto_categoria ON Producto(CatPro);

-- Índice para estado de pedidos
CREATE INDEX idx_pedido_estado ON Pedido(EstPed);
```

---

## 🔐 Consideraciones de Seguridad

1. **Contraseñas:** Actualmente se almacenan en texto plano. **Implementar hashing con `password_hash()`**
2. **Integridad Referencial:** Usar `ON DELETE CASCADE` o `ON DELETE SET NULL` según lógica de negocio
3. **Validación:** Implementar CHECK constraints para estados válidos (requiere MySQL 8.0+)
4. **Auditoría:** Considerar triggers para logging automático de cambios críticos

---

**Última actualización:** Enero 2026
