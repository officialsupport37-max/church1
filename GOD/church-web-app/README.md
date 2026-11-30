# Church Web Application

A full-stack church web app built with PHP 8+, SQLite, Bootstrap 5, and Vanilla JS.

## Requirements
- PHP 8.0+
- Composer
- Apache with mod_rewrite (or Nginx)

## Setup
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure values
4. Run `php storage/database/seed.php` to initialize the database
5. Point your web server document root to the `public/` directory
6. Visit `http://localhost:8000` (or your configured URL)

## Default Admin Credentials
- Username: `admin`
- Password: `admin123`
- **Change these immediately after first login!**

## Running Tests
```bash
vendor/bin/phpunit
npm install && npm test
```

## Directory Structure
- `public/` — Web root (only this directory is publicly accessible)
- `app/` — Application source (Config, Core, Controllers, Models, Views)
- `storage/` — Database and uploaded files (outside web root)
- `tests/` — PHPUnit and Jest test suites
