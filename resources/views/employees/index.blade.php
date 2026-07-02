@extends('layouts.app', ['title' => 'Employees'] )

@section('content')
<div class="grid gap-6 lg:grid-cols-[420px_1fr] ">
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 max-h-120">
        <h2 class="text-lg font-bold text-slate-950">Fill in the employee information below</h2>

        <form action="{{ route('employees.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">

                <div>
                    <label for="first_name" class="text-sm font-semibold text-slate-700">First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}"
                        class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">

                    @error('first_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                <div>
                    <label for="first_name" class="text-sm font-semibold text-slate-700">Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}"
                        class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">

                    @error('last_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="employee_code" class="text-sm font-semibold text-slate-700">Employee Code</label>
                <input type="text" name="employee_code" id="employee_code" value="{{ old('employee_code') }}"
                    class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('employee_code')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <div>
                <label for="position" class="text-sm font-semibold text-slate-700">Position</label>
                <input type="text" name="position" id="position" value="{{ old('position') }}"
                    class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('position')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <div>
                <label for="salary" class="text-sm font-semibold text-slate-700">Salary</label>
                <input type="number" name="salary" id="salary" value="{{ old('salary') }}"
                    class="mt-1 w-full border border-slate-300 rounded-xl px-3 py-2 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                @error('salary')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2.5 text-sm font-semibold shadow-sm rounded-xl transition hover:bg-blue-700 cursor-pointer ">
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