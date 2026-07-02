# 07 — Repository Layer

## Goal

Create a repository so the controller does not directly handle database queries.

Again, this is optional for small apps, but useful for practice.

## Step 1: Create the folder

```bash
mkdir -p app/Repositories
```

## Step 2: Create the interface

Create:

```txt
app/Repositories/EmployeeRepositoryInterface.php
```

Use this:

```php
<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface EmployeeRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function create(array $data): Employee;

    public function update(Employee $employee, array $data): bool;

    public function delete(Employee $employee): bool;
}
```

## Step 3: Create the Eloquent repository

Create:

```txt
app/Repositories/EloquentEmployeeRepository.php
```

Use this:

```php
<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentEmployeeRepository implements EmployeeRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Employee::query()
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(Employee $employee, array $data): bool
    {
        return $employee->update($data);
    }

    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }
}
```

## Step 4: Bind the interface to the implementation

Open:

```txt
app/Providers/AppServiceProvider.php
```

Use this:

```php
<?php

namespace App\Providers;

use App\Repositories\EmployeeRepositoryInterface;
use App\Repositories\EloquentEmployeeRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            EmployeeRepositoryInterface::class,
            EloquentEmployeeRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}
```

## What this means

Later, the controller will ask for:

```php
EmployeeRepositoryInterface $employees
```

Laravel will automatically provide:

```php
EloquentEmployeeRepository
```

This is dependency injection.

## Do not move on until

Run:

```bash
php artisan optimize:clear
php artisan tinker
```

Inside Tinker:

```php
app(App\Repositories\EmployeeRepositoryInterface::class);
exit
```

You should see an instance of `EloquentEmployeeRepository`.
