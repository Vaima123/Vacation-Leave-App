<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $table = 'employees';
    
    protected $fillable = [
        'employee_no',
        'assign_ma_user_id',
        'first_name',
        'middle_name',
        'last_name',
        'initials',
        'date_of_birth',
        'gender',
        'national_id',
        'passport_number',
        'mobile_no',
        'home_phone',
        'email',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'permanent_address',
        'current_address',
        'city',
        'state_province',
        'postal_code',
        'country',
        'employee_id',
        'designation',
        'department',
        'faculty',
        'date_of_appointment',
        'date_of_confirmation',
        'employment_status',
        'employment_type',
        'basic_salary',
        'highest_qualification',
        'institution',
        'graduation_year',
        'specializations',
        'professional_memberships',
        'awards_achievements',
        'bank_name',
        'bank_branch',
        'account_number',
        'account_holder_name',
        'notes',
        'is_active',
        'last_login_at'
    ];

    /**
     * Get all vacation leave requests for this employee
     */
    public function vacationLeaves(): HasMany
    {
        return $this->hasMany(VacationLeave::class, 'employee_no', 'employee_no');
    }

    /**
     * Get the MA (Manager Assistant) who manages this employee
     */
    public function managerAssistant(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assign_ma_user_id', 'employee_no');
    }

    /**
     * Get all employees managed by this MA
     */
    public function managedEmployees(): HasMany
    {
        return $this->hasMany(Employee::class, 'assign_ma_user_id', 'employee_no');
    }

    /**
     * Get all vacation leave requests from employees managed by this MA
     */
    public function managedVacationLeaves(): HasMany
    {
        return $this->hasManyThrough(
            VacationLeave::class,
            Employee::class,
            'assign_ma_user_id', // Foreign key on employees table
            'employee_no', // Foreign key on vacation_leave_requests table
            'employee_no', // Local key on employees table (MA's employee_no)
            'employee_no' // Local key on employees table (managed employee's employee_no)
        );
    }

    /**
     * Check if this employee is an MA (Manager Assistant)
     */
    public function isManagerAssistant(): bool
    {
        return $this->managedEmployees()->exists();
    }

    /**
     * Get the full name of the employee
     */
    public function getFullNameAttribute(): string
    {
        $parts = [];
        if ($this->first_name) $parts[] = $this->first_name;
        if ($this->middle_name) $parts[] = $this->middle_name;
        if ($this->last_name) $parts[] = $this->last_name;
        
        if (empty($parts)) {
            return trim(($this->initials ?? '') . ' ' . ($this->last_name ?? ''));
        }
        
        return implode(' ', $parts);
    }

    /**
     * Get the display name (initials + last name if available)
     */
    public function getDisplayNameAttribute(): string
    {
        return trim(($this->initials ?? '') . ' ' . ($this->last_name ?? ''));
    }

    /**
     * Get complete address
     */
    public function getCompleteAddressAttribute(): string
    {
        $parts = [];
        if ($this->current_address) $parts[] = $this->current_address;
        if ($this->city) $parts[] = $this->city;
        if ($this->state_province) $parts[] = $this->state_province;
        if ($this->postal_code) $parts[] = $this->postal_code;
        if ($this->country) $parts[] = $this->country;
        
        return implode(', ', $parts);
    }

    /**
     * Get age from date of birth
     */
    public function getAgeAttribute(): ?int
    {
        if ($this->date_of_birth) {
            return now()->diffInYears($this->date_of_birth);
        }
        return null;
    }

    /**
     * Scope to get employees managed by a specific MA
     */
    public function scopeManagedBy($query, $maEmployeeNo)
    {
        return $query->where('assign_ma_user_id', $maEmployeeNo);
    }

    /**
     * Scope to get MAs only
     */
    public function scopeManagerAssistants($query)
    {
        return $query->whereIn('employee_no', function($subQuery) {
            $subQuery->select('assign_ma_user_id')
                     ->from('employees')
                     ->whereNotNull('assign_ma_user_id');
        });
    }
}