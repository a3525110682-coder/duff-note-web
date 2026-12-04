# Duff-Note — Sistema de Inventario y Punto de Venta (Laravel)

Migración del sistema Duff-Note (Java NetBeans) a una aplicación web en **Laravel 12 + MySQL/MariaDB**.
Módulos: Inicio (dashboard), Ventas, Productos, Categorías, Clientes, Proveedores, Movimientos de inventario, Usuarios, Reportes y Acerca de.

## Contenido del repositorio

| Ruta | Qué es |
|---|---|
| `app/`, `routes/`, `resources/views/` | Código de la aplicación (controladores, modelos, vistas Blade) |
| `database/duffnote_listo.sql` | **Base de datos completa para uso local** (XAMPP/phpMyAdmin). Crea la base `inventario_laravel` |
| `database/duffnote_hosting.sql` | La misma base **para hosting** (sin `CREATE DATABASE` ni `USE`) |
| `.env.example` | Configuración para trabajar en local |
| `.env.production.example` | Plantilla de configuración para el servidor web |
| `.htaccess` (raíz) | Redirige las peticiones a `public/` en hosting compartido (InfinityFree) |

## Usuarios de prueba

Se puede entrar con el **usuario** o con el **correo**.

| Usuario | Contraseña | Rol |
|---|---|---|
| `profesor` | `Profesor2026*` | Administrador (cuenta para revisión) |
| `admin` | `DuffNote2026*` | Administrador |
| `cajero1` | `Caja2026*` | Cajero |
| `almacen1` | `Almacen2026*` | Almacenista |

## Instalación local (XAMPP, Windows)

1. Clonar el repositorio dentro de `C:\xampp\htdocs\`:
   ```bash
   git clone <url-del-repositorio> duff-note-web
   cd duff-note-web
   ```
2. Instalar dependencias (PHP 8.2 o superior):
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. En phpMyAdmin → **Importar** → `database/duffnote_listo.sql` (crea la base `inventario_laravel` con datos y usuarios).
4. Revisar en `.env` los datos `DB_DATABASE=inventario_laravel`, `DB_USERNAME=root`, `DB_PASSWORD=` (vacío en XAMPP).
5. Ejecutar:
   ```bash
   php artisan serve
   ```
   y abrir `http://127.0.0.1:8000`.

## Publicación en un servidor web

Ver el **Manual de implementación en servidor web** (entregable de la actividad): resume cómo publicar en InfinityFree (gratuito) usando `.env.production.example`, `.htaccess` y `database/duffnote_hosting.sql`.

## Notas de la versión

- Se corrigieron las contraseñas de los usuarios en el SQL: los hashes anteriores no eran válidos y ningún usuario podía iniciar sesión.
- Se agregaron las tablas `cache` y `cache_locks` que Laravel necesita con `CACHE_STORE=database`.
- `composer.json` se alineó con `composer.lock` (Laravel 12).
