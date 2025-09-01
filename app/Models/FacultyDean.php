<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDean extends Model
{
    protected $table = 'faculty_deans';
    
    protected $fillable = [
        'faculty_id',
        'email',
        'emp_no',
        'appointmemt_type',
        'dean_user_id',
        'start_date',
        'end_date',
        'active_status',
        'added_user_id'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'active_status' => 'boolean'
    ];

    /**
     * Get the faculty that this dean manages
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    /**
     * Get the employee record for this dean
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_no', 'employee_no');
    }

    /**
     * Scope to get only active faculty deans
     */
    public function scopeActive($query)
    {
        return $query->where('active_status', 1);
    }

    /**
     * Scope to get faculty dean by employee number
     */
    public function scopeByEmployeeNumber($query, $empNo)
    {
        return $query->where('emp_no', $empNo);
    }
}
