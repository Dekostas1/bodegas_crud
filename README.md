# CRUD Gestión de Bodegas

Sistema de gestión de bodegas desarrollado con PHP 8, PostgreSQL y JavaScript vanilla.

## Requisitos

- PHP 8.0+
- PostgreSQL 12+
- Apache
- Git

## Instalación

1. Clonar repositorio:
git clone https://github.com/Dekostas1/bodegas_crud.git

2. Colocar en `C:\xampp\htdocs\bodegas_crud`

3. Crear base de datos `bodegas_db` en PostgreSQL

4. Ejecutar SQL en pgAdmin:
```sql
CREATE TABLE encargados (
    id SERIAL PRIMARY KEY,
    run VARCHAR(20) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    primer_apellido VARCHAR(100) NOT NULL,
    segundo_apellido VARCHAR(100),
    direccion VARCHAR(255),
    telefono VARCHAR(20)
);

CREATE TABLE bodegas (
    id SERIAL PRIMARY KEY,
    codigo VARCHAR(5) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    dotacion INT NOT NULL,
    estado VARCHAR(20) DEFAULT 'Activada',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    encargado_id INT,
    FOREIGN KEY (encargado_id) REFERENCES encargados(id)
);
```

5. Iniciar Apache en XAMPP

6. Abrir: `http://localhost/bodegas_crud/index.php`

## Funcionalidades

- ✅ **Crear bodegas** - Agregar nuevas bodegas al sistema
- ✅ **Listar bodegas** - Ver todas las bodegas con filtro por estado
- ✅ **Editar bodegas** - Actualizar datos de bodegas existentes
- ✅ **Eliminar bodegas** - Eliminar bodegas con confirmación

## Estructura de archivos

bodegas_crud/
├── index.php          # Listado principal
├── crear.php          # Formulario crear bodega
├── editar.php         # Formulario editar bodega
├── eliminar.php       # Confirmación eliminar
├── conexion.php       # Conexión PostgreSQL
├── style.css          # Estilos
├── script.js          # JavaScript validaciones
└── README.md          # Este archivo

## Base de Datos

### Tabla: bodegas
- id (SERIAL) - Identificador único
- codigo (VARCHAR 5) - Código alfanumérico único
- nombre (VARCHAR 100) - Nombre de la bodega
- direccion (VARCHAR 255) - Dirección física
- dotacion (INT) - Cantidad de personas
- estado (VARCHAR 20) - Activada/Desactivada
- fecha_creacion (TIMESTAMP) - Fecha de creación
- encargado_id (INT) - FK a encargados

### Tabla: encargados
- id (SERIAL) - Identificador único
- run (VARCHAR 20) - RUN del encargado
- nombre (VARCHAR 100) - Nombre
- primer_apellido (VARCHAR 100) - Primer apellido
- segundo_apellido (VARCHAR 100) - Segundo apellido
- direccion (VARCHAR 255) - Dirección
- telefono (VARCHAR 20) - Teléfono

## Tecnologías utilizadas

- **Backend:** PHP 8.0
- **Base de datos:** PostgreSQL
- **Frontend:** HTML5, CSS3, JavaScript Vanilla
- **Servidor:** Apache (XAMPP)

## Autor

Benjamín Bravo - 2026
