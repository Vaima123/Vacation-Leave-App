<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * These fields can be filled using mass assignment (e.g., Leave::create($data)).
     */
    protected $fillable = [
        'employee_id', // Foreign key linking to the employees table
        'applicant_name',
        'designation',
        'department',
        'faculty',
        'email',
        'mobile',
        'category',
        'leave_type', // NEW: Dedicated field for leave type
        'commencement_date',
        'completion_date',
        'duration_months',
        'duration_days',
        'falls_within_vacation_period',
        'purpose_remarks',
        'travel_country',
        'travel_from_date',
        'travel_to_date',
        'previous_leave_records',
        'teaching_cover_person',
        'administrative_cover_person',
        'other_cover_person',
        'work_coverage_pdf',
        'vacation_period_pdf',
        'applicant_declaration_date',
        'ma_status',
        'ma_remarks',
        'ma_date',
        'ma_signature_name',
        'ma_can_edit_applicant_data',
        'hod_status',
        'hod_remarks',
        'hod_date',
        'hod_signature_name',
        'dean_status',
        'dean_remarks',
        'dean_date',
        'dean_signature_name',
        'vc_status',
        'vc_remarks',
        'vc_date',
        'vc_signature_name',
        'draft_status',
        'ma_final_review_status',
        'ma_final_review_remarks',
        'ma_final_review_date',
    ];

    /**
     * The attributes that should be cast to native types.
     * Ensures date fields are Carbon instances and boolean fields are true/false.
     */
    protected $casts = [
        'commencement_date' => 'date',
        'completion_date' => 'date',
        'travel_from_date' => 'date',
        'travel_to_date' => 'date',
        'applicant_declaration_date' => 'date',
        'ma_date' => 'date',
        'hod_date' => 'date',
        'dean_date' => 'date',
        'vc_date' => 'date',
        'ma_final_review_date' => 'date',
        'falls_within_vacation_period' => 'boolean',
        'ma_can_edit_applicant_data' => 'boolean',
    ];

    /**
     * Get the employee that owns the leave application.
     * Defines a many-to-one relationship: many leave applications belong to one employee.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function travels()
    {
        return $this->hasMany(LeaveTravel::class);
    }
}