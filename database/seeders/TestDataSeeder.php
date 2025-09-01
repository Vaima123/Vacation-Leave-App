<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create test employees
        $employees = [
            [
                'employee_id' => 'EMP001',
                'full_name' => 'John Doe',
                'designation' => 'MA',
                'department' => 'Computer Science',
                'faculty' => 'Engineering',
                'mobile_number' => '0771234567',
                'email' => 'john.doe@university.edu',
                'password' => Hash::make('password123'),
                'category' => 'Academic',
            ],
            [
                'employee_id' => 'EMP002',
                'full_name' => 'Jane Smith',
                'designation' => 'HOD',
                'department' => 'Mathematics',
                'faculty' => 'Science',
                'mobile_number' => '0772345678',
                'email' => 'jane.smith@university.edu',
                'password' => Hash::make('password123'),
                'category' => 'Academic',
            ],
            [
                'employee_id' => 'EMP003',
                'full_name' => 'Bob Wilson',
                'designation' => 'Dean',
                'department' => 'Physics',
                'faculty' => 'Science',
                'mobile_number' => '0773456789',
                'email' => 'bob.wilson@university.edu',
                'password' => Hash::make('password123'),
                'category' => 'Academic',
            ],
            [
                'employee_id' => 'EMP004',
                'full_name' => 'Alice Brown',
                'designation' => 'VC',
                'department' => 'Administration',
                'faculty' => 'Administration',
                'mobile_number' => '0774567890',
                'email' => 'alice.brown@university.edu',
                'password' => Hash::make('password123'),
                'category' => 'Executive Officer',
            ],
            [
                'employee_id' => 'EMP005',
                'full_name' => 'Charlie Davis',
                'designation' => 'Applicant',
                'department' => 'Chemistry',
                'faculty' => 'Science',
                'mobile_number' => '0775678901',
                'email' => 'charlie.davis@university.edu',
                'password' => Hash::make('password123'),
                'category' => 'Academic',
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::create($employeeData);
        }

        // Create test leave applications
        $leaves = [
            [
                'employee_id' => 5, // Charlie Davis (Applicant)
                'applicant_name' => 'Charlie Davis',
                'designation' => 'Applicant',
                'department' => 'Chemistry',
                'faculty' => 'Science',
                'email' => 'charlie.davis@university.edu',
                'mobile' => '0775678901',
                'category' => 'Academic',
                'leave_type' => 'Annual Leave',
                'commencement_date' => '2025-08-01',
                'completion_date' => '2025-08-15',
                'duration_months' => 0,
                'duration_days' => 14,
                'falls_within_vacation_period' => true,
                'purpose_remarks' => 'Family vacation and personal time',
                'travel_country' => 'France',
                'travel_from_date' => '2025-08-01',
                'travel_to_date' => '2025-08-15',
                'previous_leave_records' => '2024: 10 days annual leave',
                'teaching_cover_person' => 'Dr. Sarah Johnson',
                'administrative_cover_person' => 'Prof. Mike Wilson',
                'other_cover_person' => 'Dr. Tom Brown',
                'applicant_declaration_date' => Carbon::now(),
                'ma_status' => 'pending',
                'ma_remarks' => null,
                'ma_date' => null,
                'ma_signature_name' => null,
                'ma_can_edit_applicant_data' => true,
                'hod_status' => 'pending',
                'hod_remarks' => null,
                'hod_date' => null,
                'hod_signature_name' => null,
                'dean_status' => 'pending',
                'dean_remarks' => null,
                'dean_date' => null,
                'dean_signature_name' => null,
                'vc_status' => 'pending',
                'vc_remarks' => null,
                'vc_date' => null,
                'vc_signature_name' => null,
                'ma_final_review_status' => 'pending',
                'ma_final_review_remarks' => null,
                'ma_final_review_date' => null,
            ],
            [
                'employee_id' => 5, // Charlie Davis (Applicant)
                'applicant_name' => 'Charlie Davis',
                'designation' => 'Applicant',
                'department' => 'Chemistry',
                'faculty' => 'Science',
                'email' => 'charlie.davis@university.edu',
                'mobile' => '0775678901',
                'category' => 'Academic',
                'leave_type' => 'Sick Leave',
                'commencement_date' => '2025-07-20',
                'completion_date' => '2025-07-25',
                'duration_months' => 0,
                'duration_days' => 5,
                'falls_within_vacation_period' => false,
                'purpose_remarks' => 'Medical treatment and recovery',
                'travel_country' => null,
                'travel_from_date' => null,
                'travel_to_date' => null,
                'previous_leave_records' => null,
                'teaching_cover_person' => 'Dr. Sarah Johnson',
                'administrative_cover_person' => null,
                'other_cover_person' => null,
                'applicant_declaration_date' => Carbon::now(),
                'ma_status' => 'reviewed',
                'ma_remarks' => 'Application approved for medical reasons',
                'ma_date' => Carbon::now(),
                'ma_signature_name' => 'John Doe',
                'ma_can_edit_applicant_data' => false,
                'hod_status' => 'recommended',
                'hod_remarks' => 'Recommended for approval',
                'hod_date' => Carbon::now(),
                'hod_signature_name' => 'Jane Smith',
                'dean_status' => 'pending',
                'dean_remarks' => null,
                'dean_date' => null,
                'dean_signature_name' => null,
                'vc_status' => 'pending',
                'vc_remarks' => null,
                'vc_date' => null,
                'vc_signature_name' => null,
                'ma_final_review_status' => 'pending',
                'ma_final_review_remarks' => null,
                'ma_final_review_date' => null,
            ],
        ];

        foreach ($leaves as $leaveData) {
            Leave::create($leaveData);
        }

        $this->command->info('Test data seeded successfully!');
        $this->command->info('Test Accounts:');
        $this->command->info('MA: john.doe@university.edu / password123');
        $this->command->info('HOD: jane.smith@university.edu / password123');
        $this->command->info('Dean: bob.wilson@university.edu / password123');
        $this->command->info('VC: alice.brown@university.edu / password123');
        $this->command->info('Applicant: charlie.davis@university.edu / password123');
    }
} 