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

6. Permitir que se vean las fotos y logos que suben los usuarios (solo una vez):

   ```powershell
   php artisan storage:link
   ```

7. Compilar los estilos y arrancar el proyecto (dos terminales):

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

## Controladores, rutas y vistas

Todo lo de HanndyJob se hace con **controladores** (MVC). Así están los perfiles; úsenlos como ejemplo para las ofertas, postulaciones, etc.

| Método | URL | Controlador | Acción |
|---|---|---|---|
| GET | `/elegir-rol` | `RolController@create` | Pantalla para elegir rol |
| POST | `/elegir-rol` | `RolController@store` | Guardar el rol |
| GET | `/perfil/trabajador` | `PerfilTrabajadorController@show` | Ver mi perfil |
| GET | `/perfil/trabajador/crear` | `PerfilTrabajadorController@create` | Formulario crear |
| POST | `/perfil/trabajador` | `PerfilTrabajadorController@store` | Guardar perfil nuevo |
| GET | `/perfil/trabajador/editar` | `PerfilTrabajadorController@edit` | Formulario editar |
| PUT | `/perfil/trabajador` | `PerfilTrabajadorController@update` | Guardar cambios |
| DELETE | `/perfil/trabajador` | `PerfilTrabajadorController@destroy` | Eliminar perfil |
| … | `/perfil/empleador/…` | `PerfilEmpleadorController` | Lo mismo para la empresa |
| GET | `/ofertas` | `OfertaEmpleoController@index` | Mis ofertas (filtro `?estado=activa`) |
| GET | `/ofertas/crear` | `OfertaEmpleoController@create` | Formulario publicar |
| POST | `/ofertas` | `OfertaEmpleoController@store` | Guardar oferta |
| GET | `/ofertas/{oferta}` | `OfertaEmpleoController@show` | Detalle y postulantes |
| GET | `/ofertas/{oferta}/editar` | `OfertaEmpleoController@edit` | Formulario editar |
| PUT | `/ofertas/{oferta}` | `OfertaEmpleoController@update` | Guardar cambios |
| PATCH | `/ofertas/{oferta}/estado` | `OfertaEmpleoController@cambiarEstado` | Cerrar / reabrir |
| DELETE | `/ofertas/{oferta}` | `OfertaEmpleoController@destroy` | Eliminar (si no tiene postulaciones) |

Las ofertas usan `Route::resource(...)` y una **policy** (`app/Policies/OfertaEmpleoPolicy.php`) para que un empleador solo pueda ver, editar o borrar las ofertas de su propia empresa. Las URLs `crear`/`editar` en español se configuran en `AppServiceProvider` con `Route::resourceVerbs()`.

Dónde está cada parte:

- **Rutas:** `routes/web.php` (con `role:` para limitar quién entra).
- **Controladores:** `app/Http/Controllers/`.
- **Validación:** `app/Http/Requests/` (Form Requests, con los mensajes en español y los tamaños de las columnas).
- **Vistas:** `resources/views/perfiles/{trabajador,empleador}/` → `show`, `create`, `edit` y el parcial `_form` que comparten crear y editar. Los mensajes de éxito/error están en `resources/views/partials/mensajes.blade.php`.
- **Pruebas:** `tests/Feature/PerfilTrabajadorTest.php`, `PerfilEmpleadorTest.php`, `RolesTest.php`. Correr con `php artisan test`.

Las fotos y logos se guardan en `storage/app/public/perfiles/` y en la base solo se guarda la ruta (`foto_perfil`, `logo`).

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

## Reportes con DataTables (Excel / PDF)

Las tablas de listados usan [DataTables](https://datatables.net/) con buscador, paginación en español y botones **Copiar, CSV, Excel, PDF e Imprimir**. Los archivos se cargan desde CDN en `resources/views/partials/datatables.blade.php` (incluido en el layout del panel). Hoy se usa en **Mis ofertas** (`/ofertas`) y en los **postulantes** de cada oferta.

Para convertir cualquier tabla en reporte:

```blade
<div class="tabla-reporte">
    <table class="data-table" data-titulo="Título que sale en el Excel/PDF" data-archivo="nombre-del-archivo">
        <thead>
            <tr>
                <th>Columna</th>
                <th class="no-export no-sort">Acciones</th> {{-- no sale en el reporte --}}
            </tr>
        </thead>
        <tbody>...</tbody>
    </table>
</div>
```

- Para que las fechas se ordenen bien: `<td data-order="2026-11-30">30/11/2026</td>`.
- No paginar en el controlador (`->get()`, no `->paginate()`): DataTables pagina en el navegador y así el reporte incluye todos los registros.
- La zona horaria de la aplicación es `America/Bogota` (`config/app.php`).

## Colores y marca

Los colores salen del mockup (HANN azul, DY coral, JOB verde) y están en `resources/css/app.css`:

| Clase Tailwind | Color | Uso |
|---|---|---|
| `text-hanndy-azul` / `bg-hanndy-azul` | `rgb(8, 145, 236)` | Logo |
| `text-hanndy-coral` / `border-hanndy-coral` | coral `#ff7f50` | Borde superior de tarjetas |
| `text-hanndy-verde` / `bg-hanndy-verde` | `rgb(9, 182, 17)` | Estados positivos (oferta activa) |
| `bg-accent`, botones `variant="primary"` | azul `#0671b8` | Botones y enlaces (un poco más oscuro para que se lea el texto blanco) |

- Nombre con colores: `<x-hanndy-wordmark />`. Etiqueta de estado de oferta: `<x-estado-oferta :estado="$oferta->estado" />`.
- Después de cambiar estilos o clases en las vistas: `npm run build` (o tener `npm run dev` abierto).

## Notas

- Los modelos de `app/Models` se generaron desde la base con Reliese (`php artisan code:models`). En `config/models.php` están excluidas las tablas de Laravel (`users`, `cache`, `jobs`, `sessions`…) para no sobrescribir `User.php`, y también las de Spatie (`roles`, `permissions`…). **No vuelvan a correr `code:models` sobre `perfil_trabajador` ni `perfil_empleador`**: esos modelos ya tienen métodos agregados a mano (`user()`, `fotoUrl()`, `logoUrl()`, listas de opciones) que se perderían.
- Las tablas propias de HanndyJob tienen migración (`database/migrations/2026_11_30_050000_create_hanndyjob_tables.php`); solo las crea si no existen, así que no afecta una base que ya las tenga.
- `config/livewire.php` ajusta la plantilla de páginas para que el Starter Kit funcione con Livewire 4.
- El aviso `Module "openssl" is already loaded` viene de tener `extension=openssl` repetido en `C:\xampp\php\php.ini`; no afecta el proyecto.
