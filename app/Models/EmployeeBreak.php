<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBreak extends Model
{
    use HasFactory;

    protected $table = 'employee_breaks';

    protected $fillable = [
        'employee_id',
        'biometric_id',
        'shift_id',
        'break_date',
        'start_time',
        'end_time',
        'total_minutes',
    ];

    protected $casts = [
        'break_date' => 'date',
    ];

    /* =======================
     | Relationships
     ======================= */

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    /* =======================
     | Helpers
     ======================= */

    public function calculateTotalMinutes(): void
    {
        if ($this->start_time && $this->end_time) {
            $start = now()->parse($this->start_time);
            $end = now()->parse($this->end_time);

            $this->total_minutes = $start->diffInMinutes($end);
        }
    }
}
