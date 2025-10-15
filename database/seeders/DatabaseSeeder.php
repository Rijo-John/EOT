<?php

namespace Database\Seeders;

use App\Models\Designation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $designations = [
            ['designation_xid' => 1, 'designation' => 'Administrator'],
            ['designation_xid' => 2, 'designation' => 'HR Manager'],
            ['designation_xid' => 3, 'designation' => 'Recruitment Manager'],
            ['designation_xid' => 4, 'designation' => 'Software Engineer'],
            ['designation_xid' => 5, 'designation' => 'Delivery Manager'],
        ];
        foreach ($designations as $designation) {
            Designation::updateOrCreate(['designation_xid' => $designation['designation_xid']], $designation);
        }

        User::updateOrCreate(
            ['employee_id' => 1],
            [
                'emp_code' => 'ADMIN001',
                'first_name' => 'Admin',
                'last_name' => 'User',
                'emp_name' => 'Admin User',
                'username' => 'admin',
                'email' => 'admin@example.com',
                'designation_xid' => 1,
                'designation' => 'Administrator',
                'branch' => 'Head Office',
                'practise' => 'IT',
                'emp_status' => 'Active',
                'date_of_join' => now()->format('Y-m-d'),
                'role' => 'Administrator',
                'password' => bcrypt('Think@123'),
            ]
        );
    }
}


