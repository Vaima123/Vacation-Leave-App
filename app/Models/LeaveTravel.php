<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveTravel extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_id',
        'country',
        'from_datetime',
        'to_datetime',
    ];

    protected $table = 'leave_travels';

    public function leave()
    {
        return $this->belongsTo(Leave::class);
    }
} 