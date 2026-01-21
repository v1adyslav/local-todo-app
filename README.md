# Laravel Todo App

Quick instructions to get this Todo app running in a new Laravel project.

Requirements
- PHP 8.1+
- Composer
- Laravel 9/10+ (any recent version)
- Database (MySQL / SQLite / Postgres)

Installation
1. Create a new Laravel project (or use an existing one):
   ```
   composer create-project laravel/laravel todo-app
   cd todo-app
   ```

2. Copy the files from this snippet into your project (model, migration, controller, request, views, factory, seeder, routes).

3. Configure your .env database settings.

4. Run migrations and seeders:
   ```
   php artisan migrate
   php artisan db:seed --class=TodoSeeder
   ```

5. Start the server:
   ```
   php artisan serve
   ```

6. Open http://127.0.0.1:8000/todos

Notes and next steps
- To add per-user todos, add user_id to migration/model and gate access in controller.
- To expose an API, create api routes and JSON controllers or use API resources.
- To add authentication use Laravel Breeze/Jetstream and protect routes.
