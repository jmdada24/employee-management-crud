@extends('layouts.app' , ['title' => 'Edit Employee'])

@section('content')
    <section class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="mb-6">
            <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700"> ← Back to Employees</a>
            <h2 class="mt-4 text-2xl font-bold text-slate-950">Edit Employee</h2>
            <p class="mt-1 text-sm text-slate-500">Update employee information below.</p>
            
        </div>

        <form action="{{ route('employees.update', $employee )}}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="first_name" class="text-sm font-semibold text-slate-700">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name' , $employee->first_name) }}"
                    class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition 
                    focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                    >
                    @error('first_name')
                        <p class="text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="last_name" class="text-sm font-semibold text-slate-700">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $employee->last_name )}}"
                    class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition 
                    focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                    >

                    @error('last_name')
                        <p class="text-red-600">{{ $message }}</p>
                    @enderror
                </div>


            </div>

            <div>
                <label for="employee_code" class="text-sm font-semibold text-slate-700">Employee Code</label>
                <input type="text" name="employee_code" value="{{ old('employee_code' , $employee->employee_code) }}"
                class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition 
                    focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                >
                
                @error('employee_code')
                    <p class="text-red-600">{{ $message }}</p>

                @enderror

            </div>

            <div>
                <label for="position" class="text-sm font-semibold text-slate-700">Position</label>
                <input type="text" name="position" id="position" value="{{ old('position' , $employee->position) }}"
                class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition 
                    focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                >
                @error('position')
                    <p class="text-red-600">{{ $message }}</p>

                @enderror
            </div>
          
            <div>
                <label for="position" class="text-sm font-semibold text-slate-700">Salary</label>
                <input type="text" name="salary" id="salary" value="{{ old('salary' , $employee->salary) }}"
                class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition
                    focus:border-blue-500 focus:ring-4 focus:ring-blue-100"
                >

                @error('salary')
                    <p class="text-red-600">{{ $message }}</p>

                @enderror
            </div>


            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm text-white font-semibold 
                    shadow-sm transition hover:bg-blue-700">

                    Update Employee
                </button>

                <a href="{{ route('employees.index', $employee) }}"
                    class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200"
                >Cancel</a>
            
            </div>

        </form>

    </section>


@endsection

<!-- Checking and tweak later the employees employee on where did they came from please. -->