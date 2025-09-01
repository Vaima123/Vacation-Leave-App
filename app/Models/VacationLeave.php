<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\ProcessStateService;

class VacationLeave extends Model
{
    protected $table = 'vacation_leave_requests';
    
    protected $fillable = [
        'reference_number',
        'employee_no',
        'department_id',
        'faculty_id',
        'leave_type',
        'commencement_date',
        'completion_date',
        'falls_within_vacation_period',
        'purpose_remarks',
        'vacation_period_pdf',
        'work_coverage_pdf',
        'status',
        'process_state',
        'submitted_at',
        'ma_processed_at',
        'returned_at',
        'hod_processed_at',
        'dean_processed_at',
        'vc_approved_at',
        'ma_final_edited_at',
        'finalized_at',
        'ma_comments',
        'hod_comments',
        'dean_comments',
        'vc_comments'
    ];

    protected $casts = [
        'commencement_date' => 'date',
        'completion_date' => 'date',
        'falls_within_vacation_period' => 'boolean',
        'submitted_at' => 'datetime',
        'ma_processed_at' => 'datetime',
        'returned_at' => 'datetime',
        'hod_processed_at' => 'datetime',
        'dean_processed_at' => 'datetime',
        'vc_approved_at' => 'datetime',
        'ma_final_edited_at' => 'datetime',
        'finalized_at' => 'datetime'
    ];

    /**
     * Get the employee who submitted this leave request
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_no', 'employee_no');
    }

    /**
     * Get the department for this leave request
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Department::class, 'department_id');
    }

    /**
     * Get the faculty for this leave request
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Faculty::class, 'faculty_id');
    }

    /**
     * Get the MA who manages the employee who submitted this request
     */
    public function managerAssistant(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_no', 'employee_no')
                    ->via('employee');
    }

    /**
     * Get travel details for this leave request
     */
    public function travels(): HasMany
    {
        return $this->hasMany(VacationLeaveTravel::class, 'vacation_leave_id');
    }

    /**
     * Get process state details
     */
    public function getProcessStateDetailsAttribute()
    {
        return ProcessStateService::getProcessStateDetails($this->process_state);
    }

    /**
     * Check if the current process state allows a specific action
     */
    public function canTransitionTo($newState): bool
    {
        return ProcessStateService::isValidTransition($this->process_state, $newState);
    }

    /**
     * Update process state
     */
    public function updateProcessState($newState, $comments = null, $role = null): bool
    {
        return ProcessStateService::updateProcessState($this->id, $newState, $comments, $role);
    }

    /**
     * Get process timeline
     */
    public function getProcessTimelineAttribute()
    {
        return ProcessStateService::getProcessTimeline($this->id);
    }

    /**
     * Scope to get leaves for employees managed by a specific MA
     */
    public function scopeForMa($query, $maEmployeeNo)
    {
        return $query->whereIn('employee_no', function($subQuery) use ($maEmployeeNo) {
            $subQuery->select('employee_no')
                     ->from('employees')
                     ->where('assign_ma_user_id', $maEmployeeNo);
        });
    }

    /**
     * Scope to get leaves by process state
     */
    public function scopeByProcessState($query, $state)
    {
        return $query->where('process_state', $state);
    }

    /**
     * Scope to get pending leaves (not finalized)
     */
    public function scopePending($query)
    {
        return $query->where('process_state', '!=', ProcessStateService::MA_FINALIZE);
    }

    /**
     * Scope to get leaves that need MA attention
     */
    public function scopeNeedsMaAttention($query)
    {
        return $query->whereIn('process_state', [
            ProcessStateService::PROCESS_IN_MA,
            ProcessStateService::MA_FINAL_EDIT
        ]);
    }

    /**
     * Get the duration of the leave in days
     */
    public function getDurationAttribute(): int
    {
        if ($this->commencement_date && $this->completion_date) {
            return $this->commencement_date->diffInDays($this->completion_date) + 1;
        }
        return 0;
    }

    /**
     * Check if this leave request is in editing state
     */
    public function isEditing(): bool
    {
        return $this->process_state === ProcessStateService::EDITING;
    }

    /**
     * Check if this leave request is in MA processing state
     */
    public function isInMaProcessing(): bool
    {
        return $this->process_state === ProcessStateService::PROCESS_IN_MA;
    }

    /**
     * Check if this leave request is finalized
     */
    public function isFinalized(): bool
    {
        return $this->process_state === ProcessStateService::MA_FINALIZE;
    }
}
