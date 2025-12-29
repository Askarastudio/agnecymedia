<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'checkin_start_time',
        'checkin_end_time',
        'checkout_start_time',
        'checkout_end_time',
        'require_gps',
        'gps_radius_meters',
        'require_selfie',
        'is_active',
    ];

    protected $casts = [
        'require_gps' => 'boolean',
        'require_selfie' => 'boolean',
        'is_active' => 'boolean',
        'gps_radius_meters' => 'decimal:2',
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Check if current time is within check-in window
    public function isCheckInTime()
    {
        $now = now()->format('H:i:s');
        return $now >= $this->checkin_start_time && $now <= $this->checkin_end_time;
    }

    // Check if current time is within check-out window
    public function isCheckOutTime()
    {
        $now = now()->format('H:i:s');
        return $now >= $this->checkout_start_time && $now <= $this->checkout_end_time;
    }

    // Check if check-in is late
    public function isCheckInLate()
    {
        $now = now()->format('H:i:s');
        return $now > $this->checkin_end_time;
    }

    // Get time until check-in closes
    public function getCheckInTimeRemaining()
    {
        $now = now();
        $checkInEnd = now()->format('Y-m-d') . ' ' . $this->checkin_end_time;
        $remaining = strtotime($checkInEnd) - $now->timestamp;
        
        return max(0, $remaining);
    }
}
