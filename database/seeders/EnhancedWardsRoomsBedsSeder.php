<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ward;
use App\Models\Room;
use App\Models\Bed;

class EnhancedWardsRoomsBedsSeder extends Seeder
{
    public function run(): void
    {
        $wardData = [
            ['name' => 'General Ward - A', 'code' => 'GEN-A', 'floor' => 1, 'gender_policy' => 'Any', 'capacity' => 50],
            ['name' => 'General Ward - B', 'code' => 'GEN-B', 'floor' => 1, 'gender_policy' => 'Any', 'capacity' => 50],
            ['name' => 'ICU Ward', 'code' => 'ICU', 'floor' => 2, 'gender_policy' => 'Any', 'capacity' => 20],
            ['name' => 'Pediatric Ward', 'code' => 'PED', 'floor' => 2, 'gender_policy' => 'Any', 'capacity' => 30],
            ['name' => 'Maternity Ward', 'code' => 'MAT', 'floor' => 3, 'gender_policy' => 'Female', 'capacity' => 25],
            ['name' => 'Surgical Ward', 'code' => 'SUR', 'floor' => 3, 'gender_policy' => 'Any', 'capacity' => 40],
            ['name' => 'Cardiac Ward', 'code' => 'CAR', 'floor' => 4, 'gender_policy' => 'Any', 'capacity' => 20],
            ['name' => 'Orthopedic Ward', 'code' => 'ORT', 'floor' => 4, 'gender_policy' => 'Any', 'capacity' => 30],
        ];

        foreach ($wardData as $ward) {
            $createdWard = Ward::firstOrCreate(
                ['code' => $ward['code']],
                [
                    'name' => $ward['name'],
                    'floor' => $ward['floor'],
                    'gender_policy' => $ward['gender_policy'],
                ]
            );
            
            // Create rooms for each ward
            $numRooms = ceil($ward['capacity'] / 4); // 4 beds per room average
            
            for ($r = 1; $r <= $numRooms; $r++) {
                $bedsInRoom = min(4, $ward['capacity'] - (($r - 1) * 4));
                $room = Room::firstOrCreate([
                    'ward_id' => $createdWard->id,
                    'room_no' => $createdWard->id . '-' . str_pad($r, 2, '0', STR_PAD_LEFT),
                ], [
                    'room_type' => ['Single', 'Double', 'Triple', 'Quad'][$bedsInRoom - 1],
                    'daily_rate' => [100, 80, 60, 50][$bedsInRoom - 1],
                    'is_active' => true,
                ]);
                
                // Create beds for each room
                for ($b = 1; $b <= $bedsInRoom; $b++) {
                    Bed::firstOrCreate([
                        'room_id' => $room->id,
                        'bed_no' => $room->room_no . '-B' . $b,
                    ], [
                        'status' => 'Available',
                    ]);
                }
            }
        }
    }
}
