# 06 — Form Request Validation

## Goal

Move validation rules out of the controller and into Request classes.

This keeps the controller clean because the controller will only receive already-validated data.

---

## Step 1: Create the request classes

```bash
php artisan make:request StoreEmployeeRequest
php artisan make:request UpdateEmployeeRequest
```

This creates files inside:

```txt
app/Http/Requests
```

---

# Part A — StoreEmployeeRequest

Open:

```txt
app/Http/Requests/StoreEmployeeRequest.php
```

Use this:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code'],
            'position' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }
}
```

## Important note about `unique`

This is correct:

```php
'unique:employees,employee_code'
```

This means:

```txt
unique:table,column
```

So Laravel will check the `employee_code` column inside the `employees` table.

Do not write this:

```php
'unique:employees:employee_code'
```

That is wrong because Laravel may read `employees:employee_code` as the table name.

---

# Part B — UpdateEmployeeRequest

Open:

```txt
app/Http/Requests/UpdateEmployeeRequest.php
```

Use this:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employee = $this->route('employee');

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'employee_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_code')->ignore($employee?->id),
            ],
            'position' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }
}
```

## Why does update use `ignore()`?

When updating an employee, the employee may keep the same employee code.

Example:

```txt
Employee ID: 1
Employee Code: EMP-0001
```

If the employee updates only their name, the code is still `EMP-0001`.

Without `ignore()`, Laravel may think the employee code is already taken.

This line fixes that:

```php
Rule::unique('employees', 'employee_code')->ignore($employee?->id)
```

It means:

```txt
The employee_code must be unique,
but ignore the current employee being updated.
```

---

## Do not move on until

- both request files exist
- `authorize()` returns `true`
- the store request uses `unique:employees,employee_code`
- the update request uses `Rule::unique()->ignore(...)`
