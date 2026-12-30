<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\User;
use RuntimeException;

class EnhancedAppointmentsSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        
        $statuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled', 'NoShow'];
        $reasons = [
            'General Checkup',
            'Follow-up Consultation',
            'Complaint - Fever',
            'Complaint - Cough',
            'Complaint - Body Pain',
            'Complaint - Headache',
            'Preventive Care',
            'Chronic Disease Management',
            'Post-Operative Review',
            'Lab Report Review'
        ];

        $appointmentCount = min(100, $patients->count() * 3);
        $createdBy = User::where('email', 'test@example.com')->value('id');
        if (!$createdBy) {
            throw new RuntimeException('Run the local DatabaseSeeder before seeding appointments.');
        }
        
        for ($i = 0; $i < $appointmentCount; $i++) {
            $appointmentDate = now()->addDays(rand(-30, 60));
            $appointmentTime = sprintf('%02d:%02d:00', rand(9, 16), [0, 30][rand(0, 1)]);
            $doctor = $doctors->random();
            $patient = $patients->random();
            
            Appointment::updateOrCreate([
                'appointment_no' => 'SEED-APT-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
            ], [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'department_id' => $doctor->department_id,
                'appointment_date' => $appointmentDate->toDateString(),
                'appointment_time' => $appointmentTime,
                'status' => $statuses[array_rand($statuses)],
                'notes' => $reasons[array_rand($reasons)] . ' - Appointment for consultation',
                'created_by' => $createdBy,
            ]);
        }
    }
}
