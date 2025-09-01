<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Faculty extends Model
{
    protected $table = 'faculties';
    
    protected $fillable = [
        'faculty_name',
        'dean_email',
        'dean_user_id',
        'faculty_prefix',
        'sorting_order',
        'faculty_dean_office'
    ];

    protected $casts = [
        'sorting_order' => 'integer',
        'faculty_dean_office' => 'integer'
    ];

    /**
     * Get all departments in this faculty
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class, 'faculty_code', 'id');
    }

    /**
     * Get all employees in this faculty
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'faculty_id');
    }

    /**
     * Get all leave requests from employees in this faculty
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(VacationLeave::class, 'faculty_id');
    }
}
