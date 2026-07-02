# 05 — Model and Factory

## Goal

Configure the Employee model and create a factory for testing.

---

# Part A — Employee model

Open:

```txt
app/Models/Employee.php
```

Use this:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'employee_code',
        'position',
        'salary',
    ];

    protected function casts(): array
    {
        return [
            'salary' => 'decimal:2',
        ];
    }

    protected function fullName(): Attribute
    {
        return new Attribute(
            get: fn () => $this->name .' ' . $this->surname
        );
    }
}
```

## Why `$fillable`?

`$fillable` tells Laravel which fields can be mass assigned.

This allows code like:

```php
Employee::create($request->validated());
```

without allowing unexpected fields to be inserted.

## Why `fullName()`?

This lets you use:

```php
$employee->full_name
```

inside Blade instead of manually combining first name and last name every time.

---

# Part B — Employee factory

## Step 1: Create a factory

```bash
php artisan make:factory EmployeeFactory --model=Employee
```

## Step 2: Edit the factory

Open:

```txt
database/factories/EmployeeFactory.php
```

Use this:

```php
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'employee_code' => fake()->unique()->bothify('EMP-####'),
            'position' => fake()->jobTitle(),
            'salary' => fake()->randomFloat(2, 10000, 100000),
        ];
    }
}
```

## Step 3: Test the model using Tinker

```bash
php artisan tinker
```

Inside Tinker:

```php
App\Models\Employee::factory()->create();
App\Models\Employee::first()->full_name;
exit
```

## Do not move on until

- factory creates an employee successfully
- `$employee->full_name` works
