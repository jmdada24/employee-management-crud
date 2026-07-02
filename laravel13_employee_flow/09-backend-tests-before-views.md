# 09 — Backend Tests Before Views

## Goal

Test the backend before building the Blade views.

You will test actions that do not need the index page to render.

## Step 1: Configure testing database

Open:

```txt
phpunit.xml
```

Inside the `<php>` section, make sure you have this:

```xml
<env name="APP_ENV" value="testing"/>
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

Using `:memory:` means tests use a temporary SQLite database.

## Step 2: Create a feature test

```bash
php artisan make:test EmployeeManagementTest
```

Open:

```txt
tests/Feature/EmployeeManagementTest.php
```

Use this:

```php
<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_be_created(): void
    {
        $response = $this->post(route('employees.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'employee_code' => 'EMP-0001',
            'position' => 'Frontdesk',
            'salary' => 12000,
        ]);

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'employee_code' => 'EMP-0001',
            'position' => 'Frontdesk',
        ]);
    }

    public function test_employee_requires_valid_data(): void
    {
        $response = $this->post(route('employees.store'), [
            'first_name' => '',
            'last_name' => '',
            'employee_code' => '',
            'position' => '',
            'salary' => '',
        ]);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'employee_code',
            'position',
            'salary',
        ]);
    }

    public function test_employee_can_be_updated(): void
    {
        $employee = Employee::factory()->create([
            'employee_code' => 'EMP-0002',
        ]);

        $response = $this->put(route('employees.update', $employee), [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'employee_code' => 'EMP-0002',
            'position' => 'Manager',
            'salary' => 30000,
        ]);

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'position' => 'Manager',
        ]);
    }

    public function test_employee_can_be_deleted(): void
    {
        $employee = Employee::factory()->create();

        $response = $this->delete(route('employees.destroy', $employee));

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id,
        ]);
    }
}
```

## Step 3: Run the tests

```bash
php artisan test
```

## Important explanation

These tests do not require the index Blade view to exist because:

- `POST /employees` redirects after storing
- `PUT /employees/{employee}` redirects after updating
- `DELETE /employees/{employee}` redirects after deleting

You are testing the backend behavior before designing the frontend.

## Do not move on until

- `php artisan test` passes
- employee creation works
- validation errors work
- employee update works
- employee deletion works
