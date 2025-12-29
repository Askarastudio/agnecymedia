<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttendanceQrSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'location_id',
        'session_date',
        'start_time',
        'end_time',
        'type',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'session_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function location()
    {
        return $this->belongsTo(OfficeLocation::class, 'location_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'session_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('session_date', today());
    }

    // Methods
    public static function generateUniqueCode()
    {
        do {
            $code = Str::upper(Str::random(12));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    public function isActive()
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        $sessionDate = $this->session_date;
        
        return $now->isSameDay($sessionDate) && 
               $now->format('H:i:s') >= $this->start_time && 
               $now->format('H:i:s') <= $this->end_time;
    }
}
