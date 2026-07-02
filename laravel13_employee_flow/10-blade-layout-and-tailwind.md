# 10 — Blade Layout and Tailwind Design

## Goal

Now that the backend works, create the main Blade layout.

This is where you start the frontend.

---

## Step 1: Create folders

```bash
mkdir -p resources/views/layouts
mkdir -p resources/views/employees
```

---

## Step 2: Create the layout file

Create:

```txt
resources/views/layouts/app.blade.php
```

## Important note about Blade view paths

Laravel views start from this folder:

```txt
resources/views
```

So this file:

```txt
resources/views/layouts/app.blade.php
```

is accessed in Blade as:

```blade
@extends('layouts.app')
```

You do not include:

```txt
resources/views
```

You also do not include:

```txt
.blade.php
```

Laravel automatically understands that.

Examples:

```txt
resources/views/layouts/app.blade.php
```

becomes:

```php
layouts.app
```

```txt
resources/views/employees/index.blade.php
```

becomes:

```php
employees.index
```

```txt
resources/views/employees/edit.blade.php
```

becomes:

```php
employees.edit
```

Important:

The layout file should be inside:

```txt
resources/views/layouts/app.blade.php
```

not:

```txt
resources/layouts/app.blade.php
```

The `views` folder is required.

---

Use this:

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Employee Management' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Laravel 13 + SQLite + Blade</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-950">Employee Management</h1>
                <p class="mt-2 text-sm text-slate-500">Practice CRUD using a backend-first Laravel flow.</p>
            </div>

            <a href="{{ route('employees.index') }}"
               class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                Employees
            </a>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
```

---

## Step 3: Verify Tailwind is running

Make sure this terminal is running:

```bash
npm run dev
```

And your Laravel server is running in another terminal:

```bash
php artisan serve
```

---

## Do not move on until

- layout file exists inside `resources/views/layouts`
- `npm run dev` is running
- `php artisan serve` is running
- you understand that `resources/views/layouts/app.blade.php` is called using `layouts.app`
