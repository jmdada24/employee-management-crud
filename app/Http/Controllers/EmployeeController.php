<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\EmployeeRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{

    public function __construct(private EmployeeRepositoryInterface $employees)
    {
        
    }

    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
        //
        return view('employees.index', ['employees' => $this->employees->paginate(10)]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():RedirectResponse
    {
        //
        return redirect()->route('employees.index');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request):RedirectResponse
    {
        //
        $this->employees->create($request->validated());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee): RedirectResponse
    {
        //
        return redirect()->route('employees.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee):View
    {
        //
        return view('employees.edit', ['employee' => $employee]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee):RedirectResponse
    {
        //
        $this->employees->update($employee, $request->validated());

        return redirect()->route('employees.index')->with('success', 'Employee updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee):RedirectResponse
    {
        //
        $this->employees->delete($employee);

        return redirect()->route('employees.index')->with('success', 'Employee deleted Successfully');

    }
}
