# 08 — Controller and Routes

## Goal

Create the resource controller and connect URLs to controller methods.

At this point, views do not exist yet. That is okay.

You can still test the backend actions that redirect, like:

```txt
store
update
destroy
```

Do not design the UI yet.

---

## Step 1: Create the controller

```bash
php artisan make:controller EmployeeController --resource --model=Employee
```

Open:

```txt
app/Http/Controllers/EmployeeController.php
```

Replace the content with this:

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\EmployeeRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private EmployeeRepositoryInterface $employees
    ) {
    }

    public function index(): View
    {
        return view('employees.index', [
            'employees' => $this->employees->paginate(10),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->employees->create($request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $this->employees->update($employee, $request->validated());

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->employees->delete($employee);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
```

---

## Why are `create()` and `show()` removed?

A Laravel resource controller usually has these methods:

```txt
index
create
store
show
edit
update
destroy
```

But this app does not need all of them.

You do not need `create()` because the add employee form is already inside the index page:

```txt
/employees
```

You also do not need `show()` because this app does not have a separate employee details page like:

```txt
/employees/1
```

So this simple CRUD app only uses:

```txt
index
store
edit
update
destroy
```

---

## Step 2: Add routes

Open:

```txt
routes/web.php
```

Use this:

```php
<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/employees');

Route::resource('employees', EmployeeController::class)->except(['create', 'show']);
```

---

## Why exclude `create` and `show`?

This line:

```php
Route::resource('employees', EmployeeController::class)->except(['create', 'show']);
```

means Laravel will create the useful CRUD routes, but it will skip routes that this app does not need.

It will skip:

```txt
GET /employees/create
GET /employees/{employee}
```

Because:

```txt
Create form is already on /employees
Show page is not needed
```

---

## Step 3: Verify the routes

Run:

```bash
php artisan route:list --name=employees
```

You should see these route names:

```txt
employees.index
employees.store
employees.edit
employees.update
employees.destroy
```

You should not expect these route names:

```txt
employees.create
employees.show
```

---

## Important note

If you visit:

```txt
/employees
```

Laravel may show an error at this point because the Blade view has not been created yet.

That is okay for now.

The backend routes can already exist before the views are created.

---

## Do not move on until

- route list shows `employees.index`
- route list shows `employees.store`
- route list shows `employees.edit`
- route list shows `employees.update`
- route list shows `employees.destroy`
- route list does not need `employees.create`
- route list does not need `employees.show`
- controller has no syntax errors
- repository is injected into the controller constructor
