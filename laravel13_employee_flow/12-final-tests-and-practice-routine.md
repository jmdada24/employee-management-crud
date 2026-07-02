# 12 — Final Tests and Practice Routine

## Goal

Finish the app and create a repeatable practice routine.

## Step 1: Add frontend HTTP tests

Now that views exist, update your feature test with these methods:

```php
public function test_employee_index_page_can_be_rendered(): void
{
    Employee::factory()->create([
        'first_name' => 'John',
        'last_name' => 'Doe',
    ]);

    $response = $this->get(route('employees.index'));

    $response->assertOk();
    $response->assertSee('John Doe');
}

public function test_employee_edit_page_can_be_rendered(): void
{
    $employee = Employee::factory()->create();

    $response = $this->get(route('employees.edit', $employee));

    $response->assertOk();
    $response->assertSee('Edit Employee');
}
```

Run:

```bash
php artisan test
```

## Step 2: Clean cache if something feels weird

```bash
php artisan optimize:clear
```

## Step 3: Check routes

```bash
php artisan route:list --name=employees
```

## Step 4: Check database manually

```bash
php artisan tinker
```

Inside Tinker:

```php
App\Models\Employee::count();
App\Models\Employee::latest()->first();
exit
```

## Practice routine to get good at Laravel

Repeat this app without looking after a few days.

### Round 1

Follow all markdown files and copy the code.

### Round 2

Follow only the headings and write the code yourself.

### Round 3

Build a new CRUD app with different data.

Example:

```txt
Student Management
Book Inventory
Product Management
Appointment Scheduling
```

### Round 4

Add one new feature:

```txt
Search employees
Sort by salary
Soft delete employees
Export table
Authentication
```

## Laravel flow to memorize

```txt
1. Plan fields
2. Create migration
3. Run migration
4. Configure model fillable/casts
5. Create factory
6. Create Form Requests
7. Create repository/interface if needed
8. Bind repository
9. Create controller
10. Register routes
11. Test backend store/update/delete
12. Create Blade layout
13. Create index/edit views
14. Test full app
```

## Common mistakes to watch for

### Mistake 1: Wrong field names

If your migration uses:

```txt
first_name
```

Do not use this in the form:

```txt
firstName
```

Keep names consistent.

### Mistake 2: Forgetting CSRF

Every POST, PUT, PATCH, DELETE form needs:

```blade
@csrf
```

PUT/PATCH/DELETE also need:

```blade
@method('PUT')
@method('DELETE')
```

### Mistake 3: Not running migrations

If the table does not exist, run:

```bash
php artisan migrate
```

### Mistake 4: Not running Vite

If Tailwind classes do not apply, run:

```bash
npm run dev
```

### Mistake 5: Testing views before they exist

Backend-first testing means testing store, update, and delete first.

After views exist, test index and edit pages.
