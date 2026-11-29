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

5. Crear la base de datos e importar la estructura. En phpMyAdmin o MySQL Workbench:
   - Crear una base llamada `hanndyjob` con cotejamiento `utf8mb4_general_ci`.
   - Importar el archivo [`database/hanndyjob_estructura.sql`](database/hanndyjob_estructura.sql).

   No hace falta `php artisan migrate`: las tablas ya vienen en el script.

6. Compilar los estilos y arrancar el proyecto (dos terminales):

   ```powershell
   npm run dev
   ```

   ```powershell
   php artisan serve
   ```

   Abrir http://127.0.0.1:8000, registrarse y entrar.

## Cómo trabajamos en equipo

- Antes de empezar, traer los cambios de los demás:

  ```powershell
  git pull origin livewire
  ```

- Cada quien trabaja una parte distinta (por ejemplo: CRUD de ofertas, postulaciones, reportes) para no editar los mismos archivos al mismo tiempo.
- Subir cambios con commits pequeños y mensajes claros:

  ```powershell
  git add .
  git commit -m "Agregar CRUD de ofertas"
  git push origin livewire
  ```

- Cuando un avance funcione, se pasa a `main` con una Pull Request en GitHub.
- Si alguien cambia la base de datos, debe volver a exportar `database/hanndyjob_estructura.sql` y subirlo, para que todos tengan la misma estructura.

## Notas

- Los modelos de `app/Models` se generaron desde la base con Reliese (`php artisan code:models`). En `config/models.php` están excluidas las tablas de Laravel (`users`, `cache`, `jobs`, `sessions`…) para no sobrescribir `User.php`.
- `config/livewire.php` ajusta la plantilla de páginas para que el Starter Kit funcione con Livewire 4.
- El aviso `Module "openssl" is already loaded` viene de tener `extension=openssl` repetido en `C:\xampp\php\php.ini`; no afecta el proyecto.
