<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admission;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\User;
use RuntimeException;

class EnhancedAdmissionsSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $createdBy = User::where('email', 'test@example.com')->value('id');
        if (!$createdBy) {
            throw new RuntimeException('Run the local DatabaseSeeder before seeding admissions.');
        }
        
        $reasons = [
            'Emergency Admission',
            'Surgery Required',
            'Chronic Disease Management',
            'Accident/Trauma',
            'Pre-operative Assessment',
            'Post-operative Care',
            'Infectious Disease',
            'Cardiac Condition',
        ];

        $numAdmissions = min(30, $patients->count());
        
        for ($i = 0; $i < $numAdmissions; $i++) {
            $admissionDate = now()->subDays(rand(1, 90));
            $dischargeDate = null;
            $status = 'Admitted';
            
            if (rand(0, 1)) {
                $dischargeDate = $admissionDate->copy()->addDays(rand(1, 30));
                $status = 'Discharged';
            }
            
            $doctor = $doctors->random();
            
            Admission::updateOrCreate([
                'admission_no' => 'SEED-ADM-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
            ], [
                'patient_id' => $patients->random()->id,
                'doctor_id' => $doctor->id,
                'department_id' => $doctor->department_id,
                'admitted_at' => $admissionDate->toDateTimeString(),
                'discharge_at' => $dischargeDate?->toDateTimeString(),
                'status' => $status,
                'diagnosis' => $reasons[array_rand($reasons)],
                'remarks' => 'Admission notes',
                'created_by' => $createdBy,
            ]);
        }
    }
}
