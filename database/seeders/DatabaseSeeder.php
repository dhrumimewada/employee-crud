<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Manager;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $departments = collect([
            'Sales',
            'HR',
            'IT',
            'Marketing',
            'Finance',
            'Operations',
        ])->mapWithKeys(function (string $name) {
            return [$name => Department::firstOrCreate(['department_name' => $name])];
        });

        $managers = collect([
            ['manager_name' => 'Michael Lee', 'email' => 'michael.lee@example.com', 'phone_number' => '555-0101'],
            ['manager_name' => 'Sarah Miller', 'email' => 'sarah.miller@example.com', 'phone_number' => '555-0102'],
            ['manager_name' => 'David Clark', 'email' => 'david.clark@example.com', 'phone_number' => '555-0103'],
            ['manager_name' => 'Emily White', 'email' => 'emily.white@example.com', 'phone_number' => '555-0104'],
            ['manager_name' => 'Robert Hall', 'email' => 'robert.hall@example.com', 'phone_number' => '555-0105'],
            ['manager_name' => 'Anna King', 'email' => 'anna.king@example.com', 'phone_number' => '555-0106'],
            ['manager_name' => 'James Carter', 'email' => 'james.carter@example.com', 'phone_number' => '555-0107'],
            ['manager_name' => 'Laura Scott', 'email' => 'laura.scott@example.com', 'phone_number' => '555-0108'],
        ])->mapWithKeys(function (array $manager) {
            return [
                $manager['manager_name'] => Manager::firstOrCreate(
                    ['manager_name' => $manager['manager_name']],
                    $manager
                ),
            ];
        });

        collect([
            ['full_name' => 'John Smith', 'employee_code' => 'E001', 'department' => 'Sales', 'manager' => 'Michael Lee', 'joining_date' => '2020-02-15'],
            ['full_name' => 'Emma Johnson', 'employee_code' => 'E002', 'department' => 'HR', 'manager' => 'Sarah Miller', 'joining_date' => '2019-05-10'],
            ['full_name' => 'Michael Brown', 'employee_code' => 'E003', 'department' => 'IT', 'manager' => 'David Clark', 'joining_date' => '2021-08-22'],
            ['full_name' => 'Sophia Davis', 'employee_code' => 'E004', 'department' => 'Marketing', 'manager' => 'Emily White', 'joining_date' => '2018-11-05'],
            ['full_name' => 'Daniel Wilson', 'employee_code' => 'E005', 'department' => 'Finance', 'manager' => 'Robert Hall', 'joining_date' => '2022-03-18'],
            ['full_name' => 'Olivia Martinez', 'employee_code' => 'E006', 'department' => 'Operations', 'manager' => 'Anna King', 'joining_date' => '2017-06-24'],
            ['full_name' => 'James Taylor', 'employee_code' => 'E007', 'department' => 'Sales', 'manager' => 'James Carter', 'joining_date' => '2020-09-30'],
            ['full_name' => 'Ava Thompson', 'employee_code' => 'E008', 'department' => 'HR', 'manager' => 'Laura Scott', 'joining_date' => '2019-12-12'],
        ])->each(function (array $employee) use ($departments, $managers) {
            Employee::firstOrCreate(
                ['employee_code' => $employee['employee_code']],
                [
                    'full_name' => $employee['full_name'],
                    'department_id' => $departments[$employee['department']]->id,
                    'manager_id' => $managers[$employee['manager']]->id,
                    'joining_date' => $employee['joining_date'],
                    'email' => strtolower(str_replace(' ', '.', $employee['full_name'])) . '@example.com',
                    'phone_number' => '555-01' . substr($employee['employee_code'], -2),
                    'address' => 'Office address',
                ]
            );
        });
    }
}
