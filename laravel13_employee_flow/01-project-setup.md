# 01 — Project Setup

## Goal

Create a fresh Laravel 13 project for an Employee Management app.

## Step 1: Create the Laravel project

```bash
laravel new employee-management
cd employee-management
```

During setup, choose something like this:

```txt
Starter kit: None
Testing framework: PHPUnit
Database: SQLite
```

If you do not have the Laravel installer, use Composer:

```bash
composer create-project laravel/laravel employee-management
cd employee-management
```

## Step 2: Run the app

```bash
php artisan serve
```

Open:

```txt
http://127.0.0.1:8000
```

## Step 3: Verify Laravel is working

You should see the default Laravel welcome page.

## Step 4: Check the important folders

You will mostly work inside these folders:

```txt
app/Models
app/Http/Controllers
app/Http/Requests
app/Repositories
resources/views
routes/web.php
database/migrations
database/factories
tests/Feature
```

Some folders, like `app/Repositories`, do not exist yet. You will create them later.

## Do not move on until

- `php artisan serve` works
- the Laravel homepage opens in your browser
- you know where `routes/web.php` is located
