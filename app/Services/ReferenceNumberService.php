<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ReferenceNumberService
{
    /**
     * Generate a unique reference number for leave applications
     * Format: ref + employee_number + department_id + faculty_id + leave_type_id(3) + increment_number
     * 
     * @param string $employeeNo
     * @param int $departmentId
     * @param int $facultyId
     * @return string
     */
    public static function generateReferenceNumber(string $employeeNo, int $departmentId, int $facultyId): string
    {
        // Get the current year for better organization
        $year = date('Y');
        
        // Leave type ID is defaulted to 3 as specified
        $leaveTypeId = '3';
        
        // Get the next increment number (000-999)
        $lastReference = DB::table('vacation_leave_requests')
            ->where('reference_number', 'like', "ref{$employeeNo}{$departmentId}{$facultyId}{$leaveTypeId}%")
            ->orderBy('reference_number', 'desc')
            ->value('reference_number');
        
        $increment = 0;
        if ($lastReference) {
            // Extract the increment part (last 3 digits)
            $increment = (int) substr($lastReference, -3);
        }
        
        // Increment and format with leading zeros
        $nextIncrement = str_pad($increment + 1, 3, '0', STR_PAD_LEFT);
        
        // Build the reference number
        $referenceNumber = "ref{$employeeNo}{$departmentId}{$facultyId}{$leaveTypeId}{$nextIncrement}";
        
        return $referenceNumber;
    }

    /**
     * Get the count of applications for an employee in the current year
     * 
     * @param string $employeeNo
     * @return int
     */
    public static function getEmployeeApplicationCount(string $employeeNo): int
    {
        $currentYear = date('Y');
        
        return DB::table('vacation_leave_requests')
            ->where('employee_no', $employeeNo)
            ->whereYear('created_at', $currentYear)
            ->count();
    }

    /**
     * Check if reference number already exists
     * 
     * @param string $referenceNumber
     * @return bool
     */
    public static function referenceExists(string $referenceNumber): bool
    {
        return DB::table('vacation_leave_requests')
            ->where('reference_number', $referenceNumber)
            ->exists();
    }
}
