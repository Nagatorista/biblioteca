<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Paso 1: Creación de Biblioteca

- Dentro de la terminal, en /var/www/html/laraveles/ introducimos composer create-project laravel/laravel biblioteca para crear la carpeta biblioteca y nos metemos con cd biblioteca.
- Nos conectamos a MySQL (sudo mysql) y creamos la base de datos y usuario:<br>
    CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;<br>
    CREATE USER 'biblioteca_user'@'localhost' IDENTIFIED BY 'TuPasswordSegura123!';<br>
    GRANT ALL PRIVILEGES ON biblioteca.* TO 'biblioteca_user'@'localhost';<br>
    FLUSH PRIVILEGES;<br>
    EXIT;<br>
    Y se edita .env con los nuevos datos (DB_CONNECTION, DB_DATABASE, DB_USERNAME, DB_PASSWORD) y el idioma español (APP_LOCALE, 
APP_FALLBACK_LOCALE).
- Instalamos laravel/ui (composer require laravel/ui) y generamos el andamiaje de autenticación con Bootstrap (php artisan ui bootstrap --auth), además de compilar assets de Bootstrap (npm install && npm run build).
- Nos ponemos permisos (sudo chown -R www-data:www-data /var/www/html/laraveles/biblioteca, sudo chmod -R 775 /var/www/html/laraveles/biblioteca/storage /var/www/html/laraveles/biblioteca/bootstrap/cache).

Con esto ya está la base lista para la página de biblioteca.

## Ajustar Usuarios

- Añadimos role a la migración de users ($table->string('role', 20)->default('lector');) y a $fillable en User (#[Fillable(['name', 'email', 'password', 'role'])]).
- Creamos AdminUserSeeder (php artisan make:seeder AdminUserSeeder) y lo llamamos dentro de run() en DatabaseSeeder ($this->call(AdminUserSeeder::class);).
- Desactivamos registro, recuperación de contraseña y verificación de Auth::routes('register' => false, 'reset' => false, 'verify' => false) en Web.
- Cambiamos el $redirectTo='/home' a admin en HomeController.

## Ajustar Modelos

- Creamos Autor (php artisan make:model Autor -mcr) y Libro (php artisan make:model Libro -mcr).
- Abrimos sus migraciones y les damos campos y reestricciones (id, nombre, apellidos, título, isbn, anio_publicacion, etc).
- Relacionamos los modelos (hasMany(Libro::class) || belongsTo(Autor::class, 'autor_id') ) y configuramos sus $fillable.

## Ajustar Middleware

- Creamos el middleware (php artisan make:middleware AdminMiddleware).
- Registramos el alias admin en App ($middleware->alias([ 'admin' => \App\Http\Middleware\AdminMiddleware::class ]);).
- Probamos el usuario administrador (php artisan migrate:fresh --seed).

## Ajustar Controladores

- Se crean controllers que faltaban (php artisan make:controller MainController, php artisan make:controller HomeController, php artisan make:controller AdminController).
- Configuramos tanto Web como los 5 controladores.

## Ajustar Blades

- Se establece la siguiente estructura en views:<br>
resources/<br>
└── views/<br>
    ├── partials/<br>
    │   └── alerts.blade.php<br>
    ├── layouts/<br>
    │   └── app.blade.php<br>
    ├── admin/<br>
    │   └── index.blade.php<br>
    ├── autor/<br>
    │   ├── index.blade.php<br>
    │   └── create.blade.php<br>
    ├── libro/<br>
    │   ├── index.blade.php<br>
    │   └── create.blade.php<br>
    ├── main/<br>
    │   └── index.blade.php<br>
    └── index.blade.php<br>
- Se configuran todos estos sitios, cada uno con una función para la página web.