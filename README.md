# HanndyJob

Plataforma web de contratación de mano de obra: los empleadores publican ofertas, los trabajadores se postulan y se gestionan contrataciones y calificaciones.

Hecho con Laravel 12, Livewire Starter Kit (Livewire 4 + Volt + Flux) y MySQL/MariaDB (XAMPP).

## Instalación (primera vez)

Requisitos: XAMPP (PHP 8.2+ y MySQL encendidos), Composer, Node.js y Git.

1. Clonar el repositorio y entrar a la rama de trabajo:

   ```powershell
   git clone https://github.com/yohan27rivera-gif/web-hanndyjob.git
   cd web-hanndyjob
   git checkout livewire
   ```

2. Instalar dependencias:

   ```powershell
   composer install
   npm install
   ```

3. Crear el archivo de entorno y la llave de la aplicación:

   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

4. En el archivo `.env`, configurar la base de datos:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hanndyjob
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Crear la base de datos. En phpMyAdmin o MySQL Workbench, crear una base vacía llamada `hanndyjob` con cotejamiento `utf8mb4_general_ci`. Luego crear todas las tablas y los roles con:

   ```powershell
   php artisan migrate
   ```

   (Otra opción: importar [`database/hanndyjob_estructura.sql`](database/hanndyjob_estructura.sql), que deja la base igual.)

6. Compilar los estilos y arrancar el proyecto (dos terminales):

   ```powershell
   npm run dev
   ```

   ```powershell
   php artisan serve
   ```

   Abrir http://127.0.0.1:8000, registrarse y entrar.

## Usuarios y roles

El registro y el inicio de sesión son los del Starter Kit (tabla `users`). Los roles se manejan con [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission):

| Rol | Qué puede hacer |
|---|---|
| `trabajador` | Crear su perfil (`perfil_trabajador`), ver ofertas y postularse |
| `empleador` | Crear el perfil de su empresa (`perfil_empleador`) y publicar ofertas |

Flujo: **registrarse → `/elegir-rol` → completar perfil → dashboard**. Mientras no tenga rol y perfil, el usuario no puede entrar al dashboard (middleware `perfil.completo`).

Para proteger una página por rol:

```php
Route::middleware(['auth', 'role:empleador'])->group(function () {
    // páginas solo para empleadores
});
```

En código: `$user->hasRole('trabajador')`, `$user->perfilTrabajador`, `$user->perfilEmpleador`. En Blade: `@role('empleador') ... @endrole`.

## Cómo trabajamos en equipo

- Antes de empezar, traer los cambios de los demás y aplicar los cambios de base de datos:

  ```powershell
  git pull origin livewire
  composer install
  php artisan migrate
  ```

- Cada quien trabaja una parte distinta (por ejemplo: CRUD de ofertas, postulaciones, reportes) para no editar los mismos archivos al mismo tiempo.
- Subir cambios con commits pequeños y mensajes claros:

  ```powershell
  git add .
  git commit -m "Agregar CRUD de ofertas"
  git push origin livewire
  ```

- Cuando un avance funcione, se pasa a `main` con una Pull Request en GitHub.
- Los cambios de base de datos se hacen con **migraciones** (`php artisan make:migration ...`), no a mano en Workbench. Así los demás los reciben con `php artisan migrate`. Después, volver a exportar `database/hanndyjob_estructura.sql`.

## Notas

- Los modelos de `app/Models` se generaron desde la base con Reliese (`php artisan code:models`). En `config/models.php` están excluidas las tablas de Laravel (`users`, `cache`, `jobs`, `sessions`…) para no sobrescribir `User.php`, y también las de Spatie (`roles`, `permissions`…).
- Las tablas propias de HanndyJob tienen migración (`database/migrations/2026_11_30_050000_create_hanndyjob_tables.php`); solo las crea si no existen, así que no afecta una base que ya las tenga.
- `config/livewire.php` ajusta la plantilla de páginas para que el Starter Kit funcione con Livewire 4.
- El aviso `Module "openssl" is already loaded` viene de tener `extension=openssl` repetido en `C:\xampp\php\php.ini`; no afecta el proyecto.
