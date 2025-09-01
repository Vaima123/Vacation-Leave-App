<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $table = 'departments';
    
    protected $fillable = [
        'department_name',
        'faculty_code',
        'head_email',
        'head_user_id',
        'name_status',
        'is_faculty_office'
    ];

    protected $casts = [
        'faculty_code' => 'integer',
        'head_user_id' => 'integer',
        'name_status' => 'integer',
        'is_faculty_office' => 'integer'
    ];

    /**
     * Get the faculty this department belongs to
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_code', 'id');
    }

    /**
     * Get all employees in this department
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'department_id');
    }

    /**
     * Get all leave requests from employees in this department
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(VacationLeave::class, 'department_id');
    }
}
