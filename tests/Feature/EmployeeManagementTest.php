<?php

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase{
    use RefreshDatabase;

    public function test_employee_can_be_created(): void{

        $response = $this->post(route('employees.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'employee_code' => 'EMP-0001',
            'position' => 'Frontdesk',
            'salary' => 1200,
        ]);

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'employee_code' => 'EMP-0001',
            'position' => 'Frontdesk',

        ]);

    }
    public function test_employee_requires_valid_data(): void{

        $response = $this->post(route('employees.store'), [
            'first_name' => '',
            'last_name' => '',
            'employee_code' => '',
            'position' => '',
            'salary' => ''

        ]);
        
        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'employee_code',
            'position', 
            'salary',

        ]);

    }


    public function test_employee_can_be_updated():void{
        $employee = Employee::factory()->create([
            'employee_code' => 'EMP-0002',
        
        ]);

        $response = $this->put(route('employees.update', $employee), [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'employee_code' => 'EMP-0002',
            'position' => 'Manager',
            'salary' => 30000

        ]);

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'position' => 'Manager',

        ]);

    }

    public function test_employee_can_be_deleted():void{
        $employee = Employee::factory()->create();

        $response = $this->delete(route('employees.destroy', $employee));

        $response->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees',[
            'id' => $employee->id,
        ]);

    }

}