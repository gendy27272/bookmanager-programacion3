# BookManager — Sistema de Gestión de Librería

Aplicación en PHP 8 (POO + PDO con sentencias preparadas), MySQL y Bootstrap 5.

## Instalación local
1. Copia la carpeta `bookmanager` a `htdocs` (XAMPP) o `www` (Laragon).
2. Importa `database/dblibreria.sql` desde phpMyAdmin.
3. Ajusta las credenciales en `config/database.php`.
4. Abre `http://localhost/bookmanager/`.

## Despliegue en InfinityFree
1. Crea la base de datos en "MySQL Databases" e impórtala desde phpMyAdmin (pestaña Importar).
2. Cambia host, nombre de base de datos, usuario y contraseña en `config/database.php`.
3. Sube el contenido de la carpeta a `htdocs` con el Online File Manager.

## Estructura
- `config/database.php`: clase `Database` (conexión PDO).
- `models/`: clases `Tienda` y `Titulo` (propiedades privadas, validaciones y CRUD).
- `views/`: vistas de cada módulo (listado, crear, editar, eliminar).
- `includes/`: cabecera con menú lateral, pie y funciones auxiliares.
