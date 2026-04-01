# Aashura - Website about Imam Hussain (AS) and the Sacrifice of Karbala

## Project Overview
Aashura is a Laravel-based website dedicated to Imam Hussain (AS) and the events of the 10th of Muharram (Ashura) in Karbala. The name "Aashura" refers to the 10th day of Muharram in the Hijri calendar, the day of the great sacrifice of Imam Hussain (AS), the grandson of Prophet Muhammad (PBUH).

## Purpose
- Educate visitors about the historical events of Karbala (61 AH / 680 CE)
- Honour the sacrifice of Imam Hussain (AS) and his companions
- Provide authentic information about the tragedy of Karbala
- Serve as a digital resource for the Muharram commemorations

## Tech Stack
- **Framework:** Laravel 13 (PHP 8.5)
- **Database:** SQLite (default, can switch to MySQL/PostgreSQL)
- **Frontend:** Blade templates + Vite (CSS/JS bundling)
- **Package Manager:** Composer (PHP), npm (JS)

## Common Commands
```bash
# Serve locally
php artisan serve

# Run migrations
php artisan migrate

# Run tests
php artisan test

# Create a controller
php artisan make:controller ControllerName

# Create a model with migration
php artisan make:model ModelName -m

# Build frontend assets
npm install && npm run dev

# Production build
npm run build

# Clear caches
php artisan optimize:clear

# Code formatting
./vendor/bin/pint
```

## Project Structure (Laravel Convention)
- `app/Models/` - Eloquent models
- `app/Http/Controllers/` - Controllers
- `app/Http/Middleware/` - Middleware
- `database/migrations/` - Database migrations
- `database/seeders/` - Database seeders
- `resources/views/` - Blade templates
- `resources/css/` - Stylesheets
- `resources/js/` - JavaScript
- `routes/web.php` - Web routes
- `public/` - Publicly accessible files (images, compiled assets)
- `config/` - Configuration files
- `tests/` - Test files

## Coding Conventions
- Follow PSR-12 coding standard (enforced via Laravel Pint)
- Use Eloquent ORM for database queries
- Keep controllers thin, use service classes for business logic
- Use Form Request classes for validation
- Write Blade templates with proper sections/layouts
- Use Laravel's built-in localization for multi-language support if needed
