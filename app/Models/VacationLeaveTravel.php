<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VacationLeaveTravel extends Model
{
    protected $table = 'vacation_leaves_travels';
    
    protected $fillable = [
        'vacation_leave_id',
        'country',
        'from_date',
        'to_date',
        'overseas_travel_instruction'
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date'
    ];

    /**
     * Get the vacation leave request this travel belongs to
     */
    public function vacationLeave(): BelongsTo
    {
        return $this->belongsTo(VacationLeave::class, 'vacation_leave_id');
    }

    /**
     * Get the duration of travel in days
     */
    public function getDurationAttribute(): int
    {
        if ($this->from_date && $this->to_date) {
            return $this->from_date->diffInDays($this->to_date) + 1;
        }
        return 0;
    }
}
