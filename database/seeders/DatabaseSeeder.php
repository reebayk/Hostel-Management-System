<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Allocation;
use App\Models\Payment;
use App\Models\Complaint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@hostel.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0300-1234567',
            'cnic' => '12345-1234567-1',
        ]);

        // Create Student Users
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $students[] = User::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@hostel.com",
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => "0300-123456{$i}",
                'cnic' => "12345-123456{$i}-1",
            ]);
        }

        // Create Rooms
        $blocks = ['A', 'B', 'C', 'D'];
        $types = ['AC', 'Non-AC'];
        $rooms = [];

        foreach ($blocks as $block) {
            for ($i = 1; $i <= 10; $i++) {
                $roomNumber = "{$block}{$i}";
                $type = $i <= 5 ? 'AC' : 'Non-AC';
                $capacity = rand(1, 3);
                $price = $type === 'AC' ? rand(8000, 12000) : rand(5000, 7000);

                $rooms[] = Room::create([
                    'room_number' => $roomNumber,
                    'block_name' => "Block {$block}",
                    'type' => $type,
                    'capacity' => $capacity,
                    'price_per_month' => $price,
                    'current_occupancy' => 0,
                    'status' => 'available',
                ]);
            }
        }

        // Create Allocations (Allocate 6 students to rooms)
        for ($i = 0; $i < 6; $i++) {
            Allocation::create([
                'student_id' => $students[$i]->id,
                'room_id' => $rooms[$i]->id,
                'join_date' => now()->subMonths(rand(1, 6)),
                'status' => 'active',
            ]);
        }

        // Create Payments for allocated students
        $months = ['2025-09', '2025-10', '2025-11', '2025-12', '2026-01'];
        foreach ($students as $index => $student) {
            if ($index < 6) { // Only for allocated students
                $allocation = $student->activeAllocation;
                if ($allocation) {
                    foreach ($months as $month) {
                        Payment::create([
                            'student_id' => $student->id,
                            'amount' => $allocation->room->price_per_month,
                            'billing_month' => $month,
                            'status' => rand(0, 1) ? 'paid' : 'pending',
                            'transaction_id' => rand(0, 1) ? 'TXN' . rand(10000, 99999) : null,
                            'payment_date' => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
                        ]);
                    }
                }
            }
        }

        // Create Complaints
        $complaintTitles = [
            'Water Supply Issue',
            'Electricity Problem',
            'Room Cleanliness',
            'Maintenance Required',
            'Noise Complaint',
            'Internet Connectivity',
            'AC Not Working',
            'Plumbing Issue',
        ];

        $descriptions = [
            'There is no water supply in my room for the past two days.',
            'The electricity keeps going out frequently in our block.',
            'The room needs proper cleaning and maintenance.',
            'The ceiling fan is not working properly and needs repair.',
            'There is excessive noise during study hours.',
            'The internet connection is very slow and keeps disconnecting.',
            'The air conditioner is not cooling properly.',
            'There is a water leakage in the bathroom.',
        ];

        foreach ($students as $index => $student) {
            if ($index < 6) { // Only for allocated students
                for ($i = 0; $i < rand(1, 3); $i++) {
                    $titleIndex = array_rand($complaintTitles);
                    Complaint::create([
                        'student_id' => $student->id,
                        'title' => $complaintTitles[$titleIndex],
                        'description' => $descriptions[$titleIndex],
                        'status' => ['open', 'in-progress', 'resolved'][rand(0, 2)],
                        'priority' => ['low', 'medium', 'high'][rand(0, 2)],
                    ]);
                }
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin credentials: admin@hostel.com / password');
        $this->command->info('Student credentials: student1@hostel.com to student10@hostel.com / password');
    }
}
