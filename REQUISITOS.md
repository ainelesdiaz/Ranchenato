# 📋 Requisitos del Sistema - Ranchenato

## 📑 Índice

1. [Requisitos Funcionales](#requisitos-funcionales)
2. [Requisitos No Funcionales](#requisitos-no-funcionales)
3. [Casos de Uso](#casos-de-uso)
4. [Reglas de Negocio](#reglas-de-negocio)

---

## 🎯 Requisitos Funcionales

Los requisitos funcionales describen **QUÉ** debe hacer el sistema.

### RF-01: Registro de Usuarios

**ID:** RF-01  
**Prioridad:** Alta  
**Categoría:** Autenticación

**Descripción:**  
El sistema debe permitir que nuevos usuarios se registren proporcionando sus datos personales.

**Actores:**  
- Usuario no registrado

**Precondiciones:**  
- Ninguna

**Entradas:**
- Nombre (NomUsu)
- Apellido (ApeUsu)
- Teléfono (TelUsu)
- Correo electrónico (CorUsu)
- Contraseña (ConUsu)

**Proceso:**
1. Usuario accede a la página de registro
2. Completa formulario con datos personales
3. Sistema valida que el correo no esté registrado
4. Sistema crea cuenta con rol "Cliente" (CodRol = 1)
5. Estado del usuario se establece como "Activo"

**Salidas:**
- Confirmación de registro exitoso
- Redirección a página de login

**Validaciones:**
- Todos los campos son obligatorios excepto teléfono
- Correo debe tener formato válido
- Correo debe ser único en el sistema
- Contraseña mínimo 6 caracteres (recomendado)

**Criterios de Aceptación:**
- ✅ Usuario puede crear cuenta nueva
- ✅ Sistema asigna automáticamente rol "Cliente"
- ✅ No permite correos duplicados
- ✅ Estado inicial es "Activo"

---

### RF-02: Inicio de Sesión

**ID:** RF-02  
**Prioridad:** Alta  
**Categoría:** Autenticación

**Descripción:**  
El sistema debe permitir a usuarios registrados iniciar sesión con sus credenciales.

**Actores:**
- Usuario registrado
- Administrador

**Precondiciones:**
- Usuario debe estar registrado
- Cuenta debe estar activa (EstUsu = 'Activo')

**Entradas:**
- Correo electrónico (CorUsu)
- Contraseña (ConUsu)

**Proceso:**
1. Usuario ingresa correo y contraseña
2. Sistema valida que el correo existe
3. Sistema verifica estado de la cuenta
4. Sistema valida contraseña
5. Sistema crea sesión
6. Sistema redirige según rol del usuario

**Salidas:**
- Sesión activa con datos del usuario
- Redirección a home_admin.php si CodRol = 2 (Administrador)
- Redirección a index.php si CodRol = 1 (Cliente)

**Validaciones:**
- Correo debe existir en base de datos
- Contraseña debe coincidir
- Cuenta no debe estar inactiva

**Criterios de Aceptación:**
- ✅ Usuarios con credenciales correctas pueden iniciar sesión
- ✅ Usuarios inactivos no pueden iniciar sesión
- ✅ Redirección correcta según rol
- ✅ Mensajes de error claros para credenciales incorrectas

---

### RF-03: Gestión de Productos (CRUD)

**ID:** RF-03  
**Prioridad:** Alta  
**Categoría:** Administración

**Descripción:**  
El sistema debe permitir a los administradores crear, leer, actualizar y eliminar productos del catálogo.

**Actores:**
- Administrador

**Precondiciones:**
- Usuario autenticado con rol de Administrador (CodRol = 2)

**Entradas:**
- Categoría (CatPro): Vinos, Whisky, Vodka, Ron, Tequila
- Nombre del producto (NomPro)
- Descripción (DesPro)
- Precio (PrePro)
- Stock (StoPro)

**Operaciones:**

#### 3.1. Crear Producto
- Completar formulario con datos del producto
- Sistema valida datos
- Sistema inserta en tabla Producto
- Confirmación de creación

#### 3.2. Listar Productos
- Sistema muestra tabla con todos los productos
- Incluye: Código, Categoría, Nombre, Descripción, Precio, Stock
- Acciones disponibles: Editar, Eliminar

#### 3.3. Actualizar Producto
- Seleccionar producto a editar
- Cargar formulario con datos actuales
- Modificar campos necesarios
- Sistema actualiza registro
- Confirmación de actualización

#### 3.4. Eliminar Producto
- Seleccionar producto a eliminar
- Sistema elimina registro
- Confirmación de eliminación

**Validaciones:**
- Nombre de producto no vacío
- Precio debe ser numérico positivo
- Stock debe ser entero no negativo
- Categoría debe ser válida

**Criterios de Aceptación:**
- ✅ Administradores pueden agregar nuevos productos
- ✅ Lista de productos se muestra correctamente
- ✅ Productos pueden ser editados
- ✅ Productos pueden ser eliminados
- ✅ Solo administradores tienen acceso

---

### RF-04: Gestión de Pedidos

**ID:** RF-04  
**Prioridad:** Alta  
**Categoría:** Operaciones

**Descripción:**  
El sistema debe permitir registrar y gestionar pedidos de clientes.

**Actores:**
- Administrador
- Cliente

**Precondiciones:**
- Usuario autenticado

**Entradas:**
- Fecha del pedido (FecPed)
- Total del pedido (TotPed)
- Estado del pedido (EstPed): Pendiente, En proceso, Entregado, Cancelado
- Código de usuario (CodUsu)

**Proceso:**
1. Administrador accede a gestión de pedidos
2. Completa formulario de nuevo pedido
3. Selecciona cliente asociado
4. Ingresa fecha, total y estado
5. Sistema crea registro en tabla Pedido

**Salidas:**
- Lista de pedidos con información completa
- Incluye nombre del usuario asociado (JOIN con tabla usuario)

**Validaciones:**
- Fecha no puede ser futura
- Total debe ser numérico positivo
- Usuario debe existir
- Estado debe ser válido

**Criterios de Aceptación:**
- ✅ Pedidos se registran correctamente
- ✅ Muestra nombre de usuario, no solo código
- ✅ Estados se actualizan correctamente
- ✅ Pedidos pueden eliminarse

---

### RF-05: Gestión de Empleados

**ID:** RF-05  
**Prioridad:** Media  
**Categoría:** Recursos Humanos

**Descripción:**  
El sistema debe permitir administrar información de empleados.

**Actores:**
- Administrador

**Precondiciones:**
- Usuario con rol de Administrador

**Entradas:**
- Documento (DocEmp) - Único
- Nombre (NomEmp)
- Apellido (ApeEmp)
- Dirección (DirEmp)
- Teléfono (TelEmp)
- Contacto/Contraseña (ConEmp)
- Rol (CodRol)

**Proceso:**
1. Administrador accede a gestión de empleados
2. Selecciona opción de agregar empleado
3. Completa formulario
4. Asigna rol al empleado
5. Sistema valida documento único
6. Sistema crea registro

**Salidas:**
- Lista de empleados con su rol asignado
- Acciones: Editar, Eliminar

**Validaciones:**
- Documento debe ser único
- Nombre y apellido obligatorios
- Rol debe existir en tabla rol

**Criterios de Aceptación:**
- ✅ Empleados se registran correctamente
- ✅ No permite documentos duplicados
- ✅ Muestra nombre del rol, no solo código
- ✅ CRUD completo funcional

---

### RF-06: Gestión de Domicilios

**ID:** RF-06  
**Prioridad:** Media  
**Categoría:** Logística

**Descripción:**  
El sistema debe permitir registrar y hacer seguimiento de entregas a domicilio.

**Actores:**
- Administrador
- Empleado de entregas

**Precondiciones:**
- Debe existir un pedido registrado
- Debe haber empleados disponibles

**Entradas:**
- Estado (EstDom): Asignado, En camino, Entregado, Fallido
- Descripción/Notas (DesDom)
- Dirección de entrega (DirDom)
- Código de pedido (CodPed)
- Código de empleado asignado (CodEmp)

**Proceso:**
1. Administrador accede a gestión de domicilios
2. Crea nuevo domicilio
3. Asocia a un pedido existente
4. Asigna empleado para entrega
5. Ingresa dirección y notas
6. Sistema crea registro

**Salidas:**
- Lista de domicilios con estado
- Información del pedido y empleado asociado

**Validaciones:**
- Pedido debe existir
- Empleado debe existir
- Estado debe ser válido

**Criterios de Aceptación:**
- ✅ Domicilios se crean correctamente
- ✅ Asociación con pedidos funciona
- ✅ Empleados se asignan correctamente
- ✅ Estados se actualizan

---

### RF-07: Gestión de Roles

**ID:** RF-07  
**Prioridad:** Media  
**Categoría:** Administración

**Descripción:**  
El sistema debe permitir crear y gestionar roles de usuario.

**Actores:**
- Administrador

**Precondiciones:**
- Usuario con rol de Administrador

**Entradas:**
- Nombre del rol (NomRol)

**Tipos de Rol:**
1. Cliente (CodRol = 1)
2. Administrador (CodRol = 2)
3. Empleado (CodRol = 3)

**Proceso:**
1. Administrador accede a gestión de roles
2. Puede crear nuevo rol
3. Puede editar nombre de rol existente
4. Puede eliminar rol (si no tiene usuarios asignados)

**Salidas:**
- Lista de roles disponibles
- Acciones: Editar, Eliminar

**Criterios de Aceptación:**
- ✅ Roles se crean correctamente
- ✅ Nombres de rol son descriptivos
- ✅ Sistema previene conflictos al eliminar

---

### RF-08: Mi Cuenta (Perfil de Usuario)

**ID:** RF-08  
**Prioridad:** Media  
**Categoría:** Usuario

**Descripción:**  
Los usuarios autenticados deben poder ver y gestionar su información personal.

**Actores:**
- Cualquier usuario autenticado

**Precondiciones:**
- Usuario debe haber iniciado sesión

**Funcionalidades:**

#### 8.1. Ver Información
- Mostrar: Nombre, Apellido, Correo, Estado

#### 8.2. Actualizar Información Personal
- Editar: Nombre, Apellido, Correo
- Sistema actualiza datos
- Actualiza variables de sesión

#### 8.3. Cambiar Contraseña
- Ingresar nueva contraseña
- Sistema actualiza contraseña

#### 8.4. Inhabilitar Cuenta
- Usuario puede desactivar su cuenta
- Estado cambia a "Inactivo"
- Cierra sesión automáticamente

#### 8.5. Eliminar Cuenta
- Usuario puede eliminar permanentemente su cuenta
- Registro se elimina de la base de datos
- Cierra sesión automáticamente

**Validaciones:**
- Correo debe ser válido y único
- Nueva contraseña mínimo 6 caracteres

**Criterios de Aceptación:**
- ✅ Usuarios pueden ver su información
- ✅ Actualización de datos funciona
- ✅ Cambio de contraseña funciona
- ✅ Inhabilitar cuenta cierra sesión
- ✅ Eliminar cuenta es permanente

---

### RF-09: Cerrar Sesión

**ID:** RF-09  
**Prioridad:** Alta  
**Categoría:** Autenticación

**Descripción:**  
Los usuarios deben poder cerrar su sesión de forma segura.

**Actores:**
- Cualquier usuario autenticado

**Proceso:**
1. Usuario hace clic en "Cerrar sesión"
2. Sistema destruye variables de sesión
3. Sistema elimina cookie de sesión
4. Sistema redirige a página de login

**Criterios de Aceptación:**
- ✅ Sesión se destruye completamente
- ✅ Usuario no puede acceder a páginas protegidas después
- ✅ Redirección correcta a login

---

### RF-10: Catálogo Público

**ID:** RF-10  
**Prioridad:** Media  
**Categoría:** Visualización

**Descripción:**  
El sistema debe mostrar un catálogo público de categorías de productos.

**Actores:**
- Visitante (no autenticado)
- Usuario autenticado

**Contenido:**
- Categorías visuales: Vinos, Whisky, Vodka, Ron, Tequila
- Imágenes representativas de cada categoría
- Navegación principal
- Enlace a login/registro

**Criterios de Aceptación:**
- ✅ Catálogo es accesible sin login
- ✅ Imágenes se cargan correctamente
- ✅ Diseño es atractivo y funcional

---

## 🔒 Requisitos No Funcionales

Los requisitos no funcionales describen **CÓMO** debe comportarse el sistema.

### RNF-01: Seguridad

**ID:** RNF-01  
**Prioridad:** Crítica

**Descripción:**  
El sistema debe proteger la información de usuarios y prevenir accesos no autorizados.

**Especificaciones:**

1. **Autenticación:**
   - ⚠️ Contraseñas deben almacenarse cifradas (PENDIENTE)
   - ✅ Sesiones deben validarse en cada página protegida
   - Control de acceso basado en roles

2. **Protección contra Inyección SQL:**
   - ✅ Usar prepared statements en todas las consultas
   - ⚠️ Migración completa pendiente

3. **Protección XSS:**
   - Sanitizar salidas con `htmlspecialchars()`
   - Validar entradas del usuario

4. **Gestión de Sesiones:**
   - Timeout de sesión (30 minutos recomendado)
   - Regeneración de ID de sesión tras login
   - Destrucción completa al cerrar sesión

**Métricas:**
- 0 vulnerabilidades críticas en producción
- 100% de consultas usando prepared statements
- Contraseñas cifradas con bcrypt/argon2

---

### RNF-02: Usabilidad

**ID:** RNF-02  
**Prioridad:** Alta

**Descripción:**  
El sistema debe ser intuitivo y fácil de usar.

**Especificaciones:**

1. **Interfaz:**
   - Diseño limpio y profesional
   - Navegación clara e intuitiva
   - Mensajes de error descriptivos
   - Mensajes de confirmación para acciones críticas

2. **Accesibilidad:**
   - Contraste adecuado de colores
   - Fuentes legibles
   - Formularios con labels claros

3. **Responsividad:**
   - Funcional en desktop (mínimo 1280px)
   - Adaptable a tablets y móviles (recomendado)

**Métricas:**
- Usuario nuevo completa registro en < 2 minutos
- Administrador encuentra funcionalidad en < 30 segundos
- 90% de satisfacción de usuarios en pruebas de usabilidad

---

### RNF-03: Rendimiento

**ID:** RNF-03  
**Prioridad:** Media

**Descripción:**  
El sistema debe responder rápidamente a las solicitudes.

**Especificaciones:**

1. **Tiempos de Respuesta:**
   - Carga de página: < 3 segundos
   - Consultas a BD: < 1 segundo
   - Operaciones CRUD: < 2 segundos

2. **Capacidad:**
   - Soportar 50 usuarios simultáneos
   - Manejar 1000+ productos en catálogo
   - Procesar 100+ pedidos diarios

3. **Optimización:**
   - Índices en tablas de BD
   - Consultas optimizadas
   - Imágenes comprimidas

**Métricas:**
- Tiempo promedio de carga < 2.5 segundos
- 99% de consultas completan en < 1 segundo

---

### RNF-04: Mantenibilidad

**ID:** RNF-04  
**Prioridad:** Media

**Descripción:**  
El código debe ser fácil de mantener y extender.

**Especificaciones:**

1. **Arquitectura:**
   - Patrón MVC claramente definido
   - Separación de responsabilidades
   - Reutilización de código

2. **Documentación:**
   - README completo
   - Comentarios en código complejo
   - Documentación de API (si aplica)

3. **Estándares:**
   - Nomenclatura consistente
   - Indentación uniforme
   - Convenciones de código seguidas

**Métricas:**
- Nuevo desarrollador comprende estructura en < 1 hora
- Cambios menores implementados en < 2 horas
- Bugs corregidos en < 24 horas

---

### RNF-05: Compatibilidad

**ID:** RNF-05  
**Prioridad:** Media

**Descripción:**  
El sistema debe funcionar en diferentes entornos.

**Especificaciones:**

1. **Navegadores:**
   - Chrome 90+
   - Firefox 88+
   - Edge 90+
   - Safari 14+ (opcional)

2. **Servidores:**
   - Apache 2.4+
   - PHP 7.4 - 8.2
   - MySQL 5.7+ o MariaDB 10.3+

3. **Sistemas Operativos:**
   - Windows 10/11
   - Ubuntu 20.04+
   - CentOS 7+
   - macOS (opcional)

**Métricas:**
- 100% funcional en navegadores principales
- 0 errores en PHP 7.4 y 8.x
- Compatible con MySQL/MariaDB

---

### RNF-06: Disponibilidad

**ID:** RNF-06  
**Prioridad:** Media

**Descripción:**  
El sistema debe estar disponible cuando se necesite.

**Especificaciones:**

1. **Uptime:**
   - 95% de disponibilidad en horario laboral
   - Mantenimientos programados fuera de horario pico

2. **Recuperación:**
   - Backup diario de base de datos
   - Recuperación en < 1 hora ante fallos
   - Plan de contingencia documentado

3. **Monitoreo:**
   - Logs de errores activados
   - Alertas de caídas del sistema

**Métricas:**
- Uptime mensual > 95%
- Tiempo medio de recuperación < 60 minutos
- Pérdida de datos máxima: 24 horas

---

### RNF-07: Escalabilidad

**ID:** RNF-07  
**Prioridad:** Baja

**Descripción:**  
El sistema debe poder crecer según las necesidades.

**Especificaciones:**

1. **Datos:**
   - Base de datos normalizada
   - Capacidad para 10,000+ usuarios
   - 50,000+ productos

2. **Funcionalidad:**
   - Arquitectura permite agregar módulos
   - Fácil integración de nuevas características

3. **Infraestructura:**
   - Preparado para migración a servidor dedicado
   - Compatible con balanceo de carga (futuro)

**Métricas:**
- Agregar nueva funcionalidad en < 1 semana
- Migración a servidor nuevo en < 1 día

---

## 📊 Casos de Uso

### CU-01: Registrar Usuario

**Actor Principal:** Usuario no registrado

**Objetivo:** Crear una cuenta en el sistema

**Flujo Principal:**
1. Usuario accede a página de registro
2. Sistema muestra formulario
3. Usuario ingresa: Nombre, Apellido, Teléfono, Correo, Contraseña
4. Usuario hace clic en "Registrar"
5. Sistema valida datos
6. Sistema crea usuario con rol "Cliente"
7. Sistema muestra confirmación
8. Usuario es redirigido a login

**Flujos Alternativos:**
- **5a.** Correo ya registrado → Mostrar error
- **5b.** Datos inválidos → Mostrar errores específicos

---

### CU-02: Iniciar Sesión como Administrador

**Actor Principal:** Administrador

**Objetivo:** Acceder al panel administrativo

**Flujo Principal:**
1. Administrador accede a login
2. Ingresa correo y contraseña
3. Sistema valida credenciales
4. Sistema verifica rol = Administrador
5. Sistema crea sesión
6. Sistema redirige a home_admin.php
7. Administrador ve panel de administración

**Flujos Alternativos:**
- **3a.** Credenciales incorrectas → Mostrar error
- **3b.** Cuenta inactiva → Denegar acceso

---

### CU-03: Gestionar Productos

**Actor Principal:** Administrador

**Objetivo:** Mantener catálogo de productos actualizado

**Flujo Principal - Agregar Producto:**
1. Administrador accede a "Productos"
2. Sistema muestra lista de productos
3. Administrador hace clic en "Agregar Producto"
4. Sistema muestra formulario
5. Administrador ingresa: Categoría, Nombre, Descripción, Precio, Stock
6. Administrador hace clic en "Guardar"
7. Sistema valida y crea producto
8. Sistema actualiza lista

**Flujo Alternativo - Editar:**
1. Administrador hace clic en "Editar" de un producto
2. Sistema carga datos en formulario
3. Administrador modifica campos
4. Sistema actualiza producto

**Flujo Alternativo - Eliminar:**
1. Administrador hace clic en "Eliminar"
2. Sistema elimina producto
3. Lista se actualiza

---

## 📜 Reglas de Negocio

### RN-01: Roles de Usuario

**Descripción:**  
Existen tres roles predefinidos que determinan permisos.

| Rol | CodRol | Permisos |
|-----|--------|----------|
| Cliente | 1 | Ver catálogo, gestionar cuenta propia |
| Administrador | 2 | Acceso completo al sistema |
| Empleado | 3 | Gestionar domicilios asignados |

### RN-02: Estados de Usuario

**Descripción:**  
Los usuarios tienen dos estados posibles.

- **Activo:** Puede iniciar sesión y usar el sistema
- **Inactivo:** No puede iniciar sesión (cuenta deshabilitada)

### RN-03: Estados de Pedido

**Descripción:**  
Los pedidos pasan por diferentes estados.

- **Pendiente:** Pedido creado, esperando procesamiento
- **En proceso:** Pedido siendo preparado
- **Entregado:** Pedido completado
- **Cancelado:** Pedido anulado

### RN-04: Categorías de Producto

**Descripción:**  
Los productos se clasifican en categorías fijas.

- Vinos
- Whisky
- Vodka
- Ron
- Tequila

### RN-05: Unicidad de Correo

**Descripción:**  
Un correo electrónico solo puede estar asociado a una cuenta de usuario.

### RN-06: Unicidad de Documento de Empleado

**Descripción:**  
El documento de identidad de un empleado debe ser único en el sistema.

### RN-07: Relación Domicilio-Pedido

**Descripción:**  
Un domicilio debe estar asociado a un pedido existente. Un pedido puede tener múltiples intentos de entrega.

### RN-08: Asignación de Rol por Defecto

**Descripción:**  
Al registrarse, los nuevos usuarios reciben automáticamente el rol "Cliente" (CodRol = 1).

---

**Última actualización:** Enero 2026  
**Versión:** 1.0
