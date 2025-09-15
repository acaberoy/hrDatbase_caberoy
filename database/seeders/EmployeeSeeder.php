<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::create([
            'first_name' => 'Adreanah',
            'last_name' => 'Caberoy',
            'phone_number' => '09123456789',
            'hire_date' => now(),
            'job_id' => 1,
            'salary' => 25000,
            'department_id' => 1,
        ]);
    }
}
