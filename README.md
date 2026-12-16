# PMMS — Project Monitoring and Management System

Laravel 12 + PHP 8.2 + MySQL application for construction project monitoring. The sidebar intentionally contains exactly six views: Home, Projects, Completed Projects, Incomplete Projects, Pending Projects, and Upcoming Projects. The sections are filters over one `projects` table; records are never duplicated.

## Windows / XAMPP installation

1. Install XAMPP with Apache, MySQL, and PHP 8.2+, then install Composer.
2. Open Windows CMD in this folder and run:

```cmd
composer install
copy .env.example .env
php artisan key:generate
```

3. Start MySQL in XAMPP. In phpMyAdmin create `pmms`. Set the MySQL values in `.env` (root with blank password is the XAMPP default).
4. Run `php artisan migrate --seed`, `php artisan storage:link`, then `php artisan serve --host=127.0.0.1 --port=8000`.
5. Open http://127.0.0.1:8000.

Demo accounts (all use `password`; change these before production): `admin@pmms.test` (Admin), `engineer@pmms.test` (Engineer), `staff@pmms.test` (Staff), and `user@pmms.test` (User). Only Admin can create or edit credentials at `/users`. Seeded projects are demonstration data.

## Scheduler

Run `php artisan schedule:work`. On production Windows Task Scheduler, run `C:\xampp\php\php.exe artisan schedule:run` every minute from the project folder.

## Testing checklist

Login as each role; create and assign a project; test filters and project detail; update progress and remarks; run `php artisan pmms:refresh-projects` twice to verify one daily increment; complete a project at 100%; upload a document; verify the progress history and activity records.

The application includes CSRF-protected forms, hashed passwords, backend role/assignment checks, transactions, indexed relationships, validation, and upload restrictions.
