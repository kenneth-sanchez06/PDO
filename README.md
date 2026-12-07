# CRUD con PDO — Gestión de Alumnos

Aplicación web ligera desarrollada en **PHP** con **PDO (`MySQL`)**, **HTML5** y **CSS3** para realizar operaciones básicas de **Crear, Leer, Actualizar y Eliminar (CRUD)** sobre el catálogo de alumnos en la base de datos `crud_pdo`.

---

## Características Principales

* **Listado y consulta (`index.php`):** Muestra los registros de la tabla `alumnos` ordenados de forma descendente por `id` (`id`, `nombre`, `email` y `created_at`), con enlaces a creación/edición y confirmación antes de eliminar.
* **Registro de alumnos (`create.php`):** Valida campos obligatorios y formato de correo (`filter_var`), inserta registros mediante consulta preparada (`INSERT INTO alumnos ... :nombre, :email`) y redirige a `index.php`.
* **Edición de alumnos (`edit.php`):** Recupera el registro por `id` (`GET`), precarga los valores actuales en el formulario y actualiza los datos mediante sentencia preparada (`UPDATE alumnos ...`).
* **Eliminación segura por `POST` (`delete.php`):** Restringe la acción al método `POST` (`405` en caso contrario), valida el `id` entero positivo (`400` si no es válido) y ejecuta la eliminación con `PDO` (`DELETE FROM alumnos WHERE id = :id`).
* **Configuración y conexión centralizada (`config.php`, `db.php`, `db_2.sql`):** Separa los parámetros de conexión (`127.0.0.1`, base `crud_pdo`, usuario `root`, `utf8mb4`), habilita `PDO::ERRMODE_EXCEPTION` y `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`, desactiva la emulación de consultas preparadas y define la tabla `alumnos` con índice único en `email`.

---

## Contenido del Proyecto

* `create.php` — Formulario y lógica `POST` para registrar un nuevo alumno.
* `delete.php` — Endpoint `POST` para eliminar un alumno por `id`.
* `edit.php` — Formulario y lógica `GET`/`POST` para consultar y actualizar un alumno existente.
* `index.php` — Vista principal con la tabla de alumnos y accesos a crear, editar y eliminar.
* `css/estilos.css` — Estilos básicos para tipografía, márgenes, tabla y botones.
* `db_2.sql` — Script SQL para crear la tabla `alumnos` (`InnoDB`, `utf8mb4_unicode_ci`) y cargar registros iniciales.
* `config.php` — Arreglo de configuración de conexión a la base de datos.
* `db.php` — Inicialización de la instancia `$pdo` y manejo de errores de conexión.

---

## Vista Previa e Instalación Local
- Clonar o descargar el proyecto en tu servidor local:**
   Coloca los archivos en tu directorio web (por ejemplo, en XAMPP/Apache) manteniendo la estructura esperada por las rutas relativas:
   * `index.php`, `create.php`, `edit.php`, `delete.php` y `css/estilos.css` en la carpeta pública (por ejemplo, `public/` o raíz del proyecto).
   * `config.php` y `db.php` en el directorio `config/` (según el `require_once __DIR__ . "/../config/db.php"` utilizado en los scripts).
- Crear la base de datos e importar la tabla:
   * Crea la base de datos `crud_pdo` en MySQL/MariaDB (desde MySQL Workbench, phpMyAdmin o CLI).
   * Ejecuta db.sql
- Ajustar credenciales de conexión:
   * Revisa `config/config.php` y actualiza `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` y `DB_CHARSET` según tu entorno local.
- Abrir en el navegador:
   * Inicia Apache y MySQL y visita `http://localhost/<ruta-del-proyecto>/index.php` para probar el listado, alta, edición y eliminación.

---

## Autor
Angel Kenneth Sánchez Sandoval
