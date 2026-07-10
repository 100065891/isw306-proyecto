# ISW306 Proyecto Integrador Grupo2 - Sistema de Ventas

## Descripción

Sistema de Ventas desarrollado como proyecto integrador de la asignatura ISW-306. La aplicación permite el registro y administración de clientes mediante un CRUD completo (Crear, Consultar, Actualizar y Eliminar registros), incorporando validaciones en tiempo real con JavaScript, persistencia de datos en MySQL mediante PHP y un sistema básico de autenticación con manejo de sesiones.

El proyecto fue desarrollado utilizando HTML5, CSS3, Bootstrap 5, JavaScript, PHP y MySQL, siguiendo un flujo de trabajo con Git y GitHub basado en ramas y Pull Requests para cada etapa del desarrollo.

---

## Tecnologías utilizadas

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- PHP
- MySQL
- XAMPP
- Git
- GitHub

---

## Funcionalidades

### Gestión de Clientes
- Registro de nuevos clientes.
- Visualización de clientes registrados.
- Edición de clientes existentes.
- Eliminación de clientes.

### Validaciones
- Validación de campos obligatorios.
- Validación de correo electrónico.
- Validación en tiempo real con JavaScript.
- Validación en backend utilizando PHP.

### Seguridad
- Sistema de autenticación mediante Login.
- Cierre de sesión (Logout).
- Manejo de sesiones con `$_SESSION`.
- Protección de rutas privadas.

### Interfaz
- Diseño responsivo utilizando Bootstrap 5.
- Dashboard principal del sistema.
- Navegación entre módulos.
- Interfaz moderna y estandarizada.

---

## Estructura del Proyecto

```text
isw306-proyecto/
│
├── backend/
│   ├── conexion.php
│   └── guardar.php
│
├── css/
│   └── style.css
│
├── database/
│   └── sistema_ventas.sql
│
├── js/
│   └── validaciones.js
│
├── actualizar.php
├── clientes.php
├── editar.php
├── eliminar.php
├── index.html
├── login.php
├── logout.php
├── registro.html
├── validar_login.php
│
└── README.md
