# SIGEL v2: gestión de préstamos de equipos de laboratorio

Aplicación web en Laravel 12 con el patrón MVC. Es la migración del Proyecto 1 (PHP puro y MySQL) y agrega el calendario de disponibilidad, la gestión de proveedores y dos reportes.

## Requisitos

- PHP 8.2 o superior con las extensiones de Laravel (XAMPP las incluye).
- Composer 2.
- MySQL o MariaDB. En XAMPP, el servidor MySQL debe estar encendido (puerto 3306).
- Git.

No necesita Node.js ni npm. Bootstrap 4.5.2 se carga desde un CDN.

## Instalación

1. Clona el repositorio y cambia a `main`:

   ```bash
   git clone https://github.com/allangamboagra/Proyecto2AllanG.git
   cd Proyecto2AllanG
   git checkout main
   ```

2. Instala las dependencias de PHP:

   ```bash
   composer install
   ```

3. Crea el archivo de entorno y genera la clave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Abre `.env` y revisa estos valores:
   - `DB_DATABASE`: nombre de la base de datos que vas a crear.
   - `DB_USERNAME` y `DB_PASSWORD`: credenciales de MySQL. En XAMPP, el usuario por defecto es `root` sin contraseña.
   - `APP_URL`: `http://127.0.0.1:8000`.

5. Crea una base de datos vacía con el nombre de `DB_DATABASE` (desde phpMyAdmin o la consola de MySQL).

6. Ejecuta las migraciones y los datos de prueba:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. Levanta el servidor:

   ```bash
   php artisan serve
   ```

   Abre `http://127.0.0.1:8000/login` en el navegador.

## Usuarios de prueba

Estos usuarios se crean con `php artisan db:seed`. Son solo para desarrollo: cambia las contraseñas antes de publicar la aplicación.

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | admin@sigel.test | Admin12345 |
| Operador | operador@sigel.test | Operador12345 |

## Permisos por rol

| Función | Administrador | Operador |
| --- | :---: | :---: |
| Ver préstamos y equipos | Sí | Sí |
| Crear solicitudes de préstamo y cambiar su estado | No | Sí |
| Crear, editar y eliminar equipos y sus fotos | Sí | No |
| Calendario de disponibilidad (solo lectura) | Sí | Sí |
| Reservar desde una celda libre del calendario | No | Sí |
| Usuarios, categorías, proveedores | Sí | No |
| Configuración de días de anticipación | Sí | No |
| Reportes (CSV e impresión) | Sí | No |

Los permisos se validan en el servidor en cada ruta con el middleware `rol`. Ocultar opciones en el menú no es el control de acceso.

## Configuración

Las variables principales de `.env` son:

- `APP_URL`, `DB_*`: dirección de la aplicación y conexión a MySQL.
- `SESSION_DRIVER=database`, `SESSION_LIFETIME=30` (en minutos), `SESSION_EXPIRE_ON_CLOSE=true`: sesión por base de datos, con expiración por inactividad y al cerrar el navegador.
- `QUEUE_CONNECTION=database`: cola de trabajos guardada en la base de datos.
- `CACHE_STORE=database`: caché en la base de datos.

La cookie `sigel_preferencias` guarda la cantidad de filas por página del listado de equipos (5, 10, 25 o 50). Dura 30 días y solo acepta esos valores; cualquier otro se ignora.

El archivo `.env` contiene secretos y no se sube al repositorio. El archivo `.env.example` sí se sube.

## Tarea programada y cola de trabajos

Para que la aplicación procese los eventos y las tareas programadas, deja estos dos comandos corriendo en terminales separadas:

```bash
php artisan schedule:work
php artisan queue:work
```

Si cambias el código y algo no se refleja, limpia las cachés:

```bash
php artisan route:clear
php artisan view:clear
php artisan config:clear
```

## Estructura del proyecto

- `app/Http/Controllers`: reciben la petición, llaman a un servicio y devuelven una vista o una redirección.
- `app/Http/Requests`: validación de formularios, con mensajes en español.
- `app/Http/Middleware`: control de roles y restauración de la sesión con "Recordarme".
- `app/Services`: reglas de negocio de préstamos, calendario, reportes, fotos de equipos, usuarios y autenticación, además de `FechaService` para validar fechas.
- `app/Models`: modelos Eloquent con sus relaciones.
- `database/migrations` y `database/seeders`: estructura de la base de datos y datos de prueba.
- `resources/views`: vistas Blade, el layout y el componente del calendario.
- `routes/web.php`: rutas con nombre, agrupadas por rol.
- `public/assets/css/styles.css`: estilos del proyecto.

Las fotos de los equipos se guardan en el disco local de Laravel, fuera de `public/`, y se sirven solo a usuarios autenticados.

## Seguridad

- Las contraseñas se guardan con hash bcrypt.
- Todos los formularios llevan token CSRF.
- Las vistas escapan la salida automáticamente con Blade.
- Las fotos se validan por tipo y tamaño, y se les asigna un nombre generado.
- El bloqueo de cuenta ocurre tras 10 intentos fallidos durante 15 minutos.

## Documentación de decisiones

Las decisiones de diseño, con sus alternativas y motivos, están en [BITACORA.md](BITACORA.md).
