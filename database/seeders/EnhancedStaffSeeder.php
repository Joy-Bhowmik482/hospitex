<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use App\Models\User;
use App\Models\Department;

class EnhancedStaffSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::all();
        
        $staffNames = [
            'Nurse Priya', 'Nurse Anjali', 'Nurse Neha', 'Nurse Ritu', 'Nurse Shreya',
            'Lab Technician Rakesh', 'Lab Technician Arun', 'Lab Technician Sanjay',
            'Receptionist Pooja', 'Receptionist Kavya',
            'Pharmacist Rahul', 'Pharmacist Dhruv',
            'Attendant Vinod', 'Attendant Ramesh', 'Attendant Suresh'
        ];
        
        foreach ($staffNames as $name) {
            $email = strtolower(str_replace(' ', '.', $name) . '@hospitex.com');
            $designation = str_starts_with($name, 'Lab Technician')
                ? 'Lab Technician'
                : explode(' ', $name, 2)[0];
            
            $user = User::where('email', $email)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt('password123'),
                    'is_active' => true,
                ]);
            }

            if (!Staff::where('user_id', $user->id)->exists()) {
                Staff::create([
                    'user_id' => $user->id,
                    'name' => $name,
                    'department_id' => $departments->random()->id,
                    'designation' => $designation,
                    'joining_date' => now()->subMonths(rand(1, 60))->toDateString(),
                    'salary' => rand(30000, 80000),
                    'is_active' => true,
                ]);
            }
        }
    }
}
