# 04 — Database Migration

## Goal

Create the `employees` table.

This should happen before the model logic and before the views.

## Step 1: Create the model and migration

```bash
php artisan make:model Employee -m
```

This creates:

```txt
app/Models/Employee.php
database/migrations/xxxx_xx_xx_xxxxxx_create_employees_table.php
```

## Step 2: Edit the migration

Open the migration file inside:

```txt
database/migrations
```

Use this code:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('employee_code')->unique();
            $table->string('position');
            $table->decimal('salary', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
```

## Why this structure?

- `id()` gives each employee a primary key.
- `employee_code` is unique because two employees should not share the same code.
- `salary` uses `decimal`, not float, because money should not be stored as floating point.
- `timestamps()` adds `created_at` and `updated_at`.

## Step 3: Run the migration

```bash
php artisan migrate
```

## Step 4: Verify the migration

Run:

```bash
php artisan migrate:status
```

You should see the employee migration marked as completed.

## Optional reset command during practice

If you are still practicing and want to reset the database:

```bash
php artisan migrate:fresh
```

Warning: this deletes existing table data.

## Do not move on until

- the `employees` table migration runs successfully
- `php artisan migrate:status` shows the migration as ran
