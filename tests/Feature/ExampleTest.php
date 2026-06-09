<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Manager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_redirects_to_the_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_employee_can_be_created_updated_and_deleted(): void
    {
        $department = Department::create(['department_name' => 'Sales']);
        $manager = Manager::create(['manager_name' => 'Michael Lee']);

        $this->post(route('employees.store'), [
            'full_name' => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'manager_id' => $manager->id,
            'joining_date' => '2026-06-09',
            'email' => 'john@example.com',
            'phone_number' => '555-0101',
            'address' => 'Main office',
        ])->assertRedirect(route('dashboard'));

        $employee = Employee::firstOrFail();

        $this->put(route('employees.update', $employee), [
            'full_name' => 'John Smith Updated',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'manager_id' => $manager->id,
            'joining_date' => '2026-06-10',
            'email' => 'john.updated@example.com',
            'phone_number' => '555-0102',
            'address' => 'Updated office',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'E001',
            'full_name' => 'John Smith Updated',
        ]);

        $this->delete(route('employees.destroy', $employee))->assertRedirect(route('dashboard'));

        $this->assertDatabaseMissing('employees', ['employee_code' => 'E001']);
    }
}
