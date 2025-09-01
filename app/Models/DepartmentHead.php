<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentHead extends Model
{
    protected $table = 'department_heads';
    
    protected $fillable = [
        'department_id',
        'email',
        'emp_no',
        'appointmemt_type',
        'head_position',
        'head_user_id',
        'start_date',
        'end_date',
        'active_status',
        'added_user_id',
        'last_update_user',
        'last_update_date'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'last_update_date' => 'date',
        'active_status' => 'boolean'
    ];

    /**
     * Get the department that this head manages
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Get the employee record for this head
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_no', 'employee_no');
    }

    /**
     * Scope to get only active department heads
     */
    public function scopeActive($query)
    {
        return $query->where('active_status', 1);
    }

    /**
     * Scope to get department head by employee number
     */
    public function scopeByEmployeeNumber($query, $empNo)
    {
        return $query->where('emp_no', $empNo);
    }
}



