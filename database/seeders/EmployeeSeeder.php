<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample employees
        $employees = [
            [
                'number' => 123,
                'last_name' => 'Cabanilla',
                'first_name' => 'Marc',
                'middle_name' => 'Cabalbag',
                'email' => 'marc@jtc.com',
                'password' => 'marc123'
            ],
            [
                'number' => 234,
                'last_name' => 'Romias',
                'first_name' => 'John Mark',
                'middle_name' => 'Alonzo',
                'email' => 'jm@jtc.com',
                'password' => 'jm123'
            ],
            [
                'number' => 345,
                'last_name' => 'Bañez',
                'first_name' => 'Billy Joene',
                'middle_name' => 'Costales',
                'email' => 'billy@jtc.com',
                'password' => 'billy123'
            ],
            [
                'number' => 456,
                'last_name' => 'Regua',
                'first_name' => 'Jared Kiel',
                'middle_name' => 'Alejandria',
                'email' => 'jared@jtc.com',
                'password' => 'jared123'
            ],
            [
                'number' => 567,
                'last_name' => 'Custodio',
                'first_name' => 'Sean Wilfred',
                'middle_name' => 'Timbreza',
                'email' => 'sean@jtc.com',
                'password' => 'sean123'
            ],
        ];

        // Seed employees table
        foreach($employees as $employee) {
            Employee::create($employee);
        }
    }
}
