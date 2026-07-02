# 11 — CRUD Views

## Goal

Create the employee list, create form, and edit form using Blade and Tailwind.

---

# Part A — Index page with create form and table

Create:

```txt
resources/views/employees/index.blade.php
```

Use this:

```blade
@extends('layouts.app', ['title' => 'Employees'])

@section('content')
    <div class="grid gap-6 lg:grid-cols-[420px_1fr]">
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 max-h-120">
            <h2 class="text-lg font-bold text-slate-950">Add Employee</h2>
            <p class="mt-1 text-sm text-slate-500">Fill in the employee information below.</p>

            <form action="{{ route('employees.store') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="first_name" class="text-sm font-semibold text-slate-700">First Name</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                               class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        @error('first_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="text-sm font-semibold text-slate-700">Last Name</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                               class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        @error('last_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="employee_code" class="text-sm font-semibold text-slate-700">Employee Code</label>
                    <input type="text" name="employee_code" id="employee_code" value="{{ old('employee_code') }}" placeholder="EMP-0001"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    @error('employee_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="position" class="text-sm font-semibold text-slate-700">Position</label>
                    <input type="text" name="position" id="position" value="{{ old('position') }}" placeholder="Frontdesk"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    @error('position')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="salary" class="text-sm font-semibold text-slate-700">Salary</label>
                    <input type="number" step="0.01" name="salary" id="salary" value="{{ old('salary') }}" placeholder="12000"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    @error('salary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Save Employee
                </button>
            </form>
        </section>

        
        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 p-6">
                <h2 class="text-lg font-bold text-slate-950">Employee List</h2>
                <p class="mt-1 text-sm text-slate-500">Manage Employee records from the table.</p>
            </div>

            <div class="overflow-x-auto ">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Employee Name</th>
                            <th class="px-6 py-3">Employee Code</th>
                            <th class="px-6 py-3">Position</th>
                            <th class="px-6 py-3">Salary</th>
                            <th class="px-6 py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($employees as $employee)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4"> {{ $employee->id }} </td>
                            <td class="px-6 py-4">{{ $employee->full_name }}</td>
                            <td class="px-6 py-4">{{ $employee->employee_code}} </td>
                            <td class="px-6 py-4">{{ $employee->position }}</td>
                            <td class="px-6 py-4">{{ $employee->salary}}</td>
                            <td class="px-6 py-4">

                                <div class="flex gap-2">
                                    <a href="{{ route('employees.edit', $employee) }}"
                                        class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-700 text-xs border border-slate-200 font-semibold transition hover:bg-slate-200 "> Edit
                                    </a>

                                    <form action="{{ route('employees.destroy' , $employee) }} " method="POST" onsubmit="return confirm('Are you sure to delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-red-600 px-3 py-1.5 text-white text-xs border border-red-600 font-semibold transition hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>

                            </td>
                        </tr>
                        
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500">
                                No employee yet. Add your first employee using the form.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
            
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $employees->links()}}
            </div>
        </section>
    </div>

@endsection
```

---

# Part B — Edit page

Create:

```txt
resources/views/employees/edit.blade.php
```

Use this:

```blade
@extends('layouts.app', ['title' => 'Edit Employee'])

@section('content')
    <section class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="mb-6">
            <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                ← Back to employees
            </a>
            <h2 class="mt-4 text-2xl font-bold text-slate-950">Edit Employee</h2>
            <p class="mt-1 text-sm text-slate-500">Update employee information below.</p>
        </div>

        <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="text-sm font-semibold text-slate-700">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $employee->first_name) }}"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    @error('first_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="last_name" class="text-sm font-semibold text-slate-700">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $employee->last_name) }}"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                    @error('last_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="employee_code" class="text-sm font-semibold text-slate-700">Employee Code</label>
                <input type="text" name="employee_code" id="employee_code" value="{{ old('employee_code', $employee->employee_code) }}"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('employee_code')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="position" class="text-sm font-semibold text-slate-700">Position</label>
                <input type="text" name="position" id="position" value="{{ old('position', $employee->position) }}"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('position')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="salary" class="text-sm font-semibold text-slate-700">Salary</label>
                <input type="number" step="0.01" name="salary" id="salary" value="{{ old('salary', $employee->salary) }}"
                       class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('salary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                    Update Employee
                </button>

                <a href="{{ route('employees.index') }}"
                   class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </section>
@endsection
```

## Step 3: Test in browser

Open:

```txt
http://127.0.0.1:8000/employees
```

Try:

1. Add an employee.
2. Add an employee with empty fields.
3. Edit an employee.
4. Delete an employee.
5. Try duplicate employee code.

## Do not move on until

- create works
- validation messages show
- table displays employees
- edit works
- delete works
