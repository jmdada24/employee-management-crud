<?php

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('test employee can be created', function () {
  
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
    
});


test('test employee requires valid data', function () {
   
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
    
});


test('test employee can be updated', function () {
   
   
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

    
});


test('test employee can be deleted', function () {
   
   
    $employee = Employee::factory()->create();

    $response = $this->delete(route('employees.destroy', $employee));

    $response->assertRedirect(route('employees.index'));

    $this->assertDatabaseMissing('employees',[
        'id' => $employee->id,
    ]);

});


