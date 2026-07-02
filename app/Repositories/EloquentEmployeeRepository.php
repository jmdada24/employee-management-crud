<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Repositories\EmployeeRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentEmployeeRepository implements EmployeeRepositoryInterface{

    public function paginate(int $perPage = 10): LengthAwarePaginator{

        return Employee::query()->orderBy('id', 'asc')->paginate($perPage);

    }
    
    public function create(array $data): Employee{
        return Employee::create($data);

    }

    public function update(Employee $employee, array $data): bool{
        
        return $employee->update($data);

    }

    public function delete(Employee $employee): bool{
        
        return $employee->delete();

    }

}