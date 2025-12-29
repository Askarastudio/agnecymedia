<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'session_id',
        'attendance_date',
        'checkin_at',
        'checkout_at',
        'status',
        'checkin_lat',
        'checkin_lng',
        'checkin_accuracy',
        'checkin_selfie_path',
        'checkout_lat',
        'checkout_lng',
        'checkout_accuracy',
        'checkout_selfie_path',
        'note',
        'checkin_note',
        'checkout_note',
        'device_info',
        'is_checkin_late',
        'late_minutes',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'checkin_at' => 'datetime',
        'checkout_at' => 'datetime',
        'checkin_lat' => 'decimal:7',
        'checkin_lng' => 'decimal:7',
        'checkin_accuracy' => 'decimal:2',
        'checkout_lat' => 'decimal:7',
        'checkout_lng' => 'decimal:7',
        'checkout_accuracy' => 'decimal:2',
        'is_checkin_late' => 'boolean',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function session()
    {
        return $this->belongsTo(AttendanceQrSession::class, 'session_id');
    }

    // Scopes
    public function scopeSearch($query, $search)
    {
        return $query->whereHas('employee', function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('employee_code', 'like', "%{$search}%");
        });
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Accessors
    public function getWorkedHoursAttribute()
    {
        if ($this->checkin_at && $this->checkout_at) {
            return $this->checkin_at->diffInHours($this->checkout_at);
        }
        return 0;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'present' => 'bg-green-100 text-green-800',
            'late' => 'bg-yellow-100 text-yellow-800',
            'absent' => 'bg-red-100 text-red-800',
            'leave' => 'bg-blue-100 text-blue-800',
            'sick' => 'bg-purple-100 text-purple-800',
            'duty' => 'bg-indigo-100 text-indigo-800',
            'off' => 'bg-gray-100 text-gray-800',
        ];

        return $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }
}
