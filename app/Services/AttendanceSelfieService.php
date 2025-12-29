<?php

namespace App\Services;

use App\Models\OfficeLocation;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceRule;
use Carbon\Carbon;

class AttendanceSelfieService
{
    /**
     * Validate GPS location against attendance rule
     */
    public function validateGpsLocation($latitude, $longitude, AttendanceRule $rule)
    {
        if (!$rule->require_gps) {
            return [
                'success' => true,
                'message' => 'GPS tidak diperlukan untuk departemen ini'
            ];
        }

        // Get office location from employee's department
        // For now, we'll use a default office location associated with department
        $officeLocation = $rule->department->officeLocations()->first();

        if (!$officeLocation) {
            return [
                'success' => false,
                'message' => 'Lokasi kantor belum dikonfigurasi untuk departemen Anda.'
            ];
        }

        $isWithinRadius = $this->calculateDistance($latitude, $longitude, $officeLocation) <= $rule->gps_radius_meters;

        if (!$isWithinRadius) {
            $distance = $this->calculateDistance($latitude, $longitude, $officeLocation);
            $requiredRadius = $rule->gps_radius_meters;
            return [
                'success' => false,
                'message' => "Anda berada di luar radius kantor. Jarak: {$distance}m, Radius: {$requiredRadius}m"
            ];
        }

        return [
            'success' => true,
            'message' => 'Lokasi GPS valid'
        ];
    }

    /**
     * Calculate distance using Haversine formula
     */
    public function calculateDistance($lat1, $lng1, $officeLocation)
    {
        $lat2 = $officeLocation->latitude;
        $lng2 = $officeLocation->longitude;

        $earthRadius = 6371000; // meters

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return round($distance, 2);
    }

    /**
     * Check if current time is valid for check-in
     */
    public function isValidCheckInTime(AttendanceRule $rule)
    {
        $now = now();
        $checkInStart = $now->copy()->setTimeFromTimeString($rule->checkin_start_time);
        $checkInEnd = $now->copy()->setTimeFromTimeString($rule->checkin_end_time);

        return $now->between($checkInStart, $checkInEnd);
    }

    /**
     * Check if current time is valid for check-out
     */
    public function isValidCheckOutTime(AttendanceRule $rule)
    {
        $now = now();
        $checkOutStart = $now->copy()->setTimeFromTimeString($rule->checkout_start_time);
        $checkOutEnd = $now->copy()->setTimeFromTimeString($rule->checkout_end_time);

        return $now->between($checkOutStart, $checkOutEnd);
    }

    /**
     * Check if check-in is late
     */
    public function isCheckInLate(AttendanceRule $rule)
    {
        $now = now();
        $checkInEnd = $now->copy()->setTimeFromTimeString($rule->checkin_end_time);

        return $now->isAfter($checkInEnd);
    }

    /**
     * Get late minutes
     */
    public function getLateMinutes(AttendanceRule $rule)
    {
        $now = now();
        $checkInEnd = $now->copy()->setTimeFromTimeString($rule->checkin_end_time);

        if ($now->isAfter($checkInEnd)) {
            return $now->diffInMinutes($checkInEnd);
        }

        return 0;
    }

    /**
     * Process check-in with selfie
     */
    public function processCheckIn(Employee $employee, AttendanceRule $rule, $latitude, $longitude, $accuracy, $selfiePath, $deviceInfo = null)
    {
        // Check if already checked in today
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        if ($existingAttendance && $existingAttendance->checkin_at) {
            return [
                'success' => false,
                'message' => 'Anda sudah melakukan check-in hari ini.'
            ];
        }

        // Validate time window
        if (!$this->isValidCheckInTime($rule)) {
            $rule->load('department');
            return [
                'success' => false,
                'message' => "Waktu check-in belum dibuka atau sudah berakhir untuk departemen {$rule->department->name}. Waktu: {$rule->checkin_start_time} - {$rule->checkin_end_time}"
            ];
        }

        // Validate GPS if required
        if ($rule->require_gps) {
            $gpsValidation = $this->validateGpsLocation($latitude, $longitude, $rule);
            if (!$gpsValidation['success']) {
                return $gpsValidation;
            }
        }

        // Create or update attendance record
        $attendance = $existingAttendance ?? Attendance::create([
            'employee_id' => $employee->id,
            'attendance_date' => today(),
        ]);

        $isLate = $this->isCheckInLate($rule);
        $lateMinutes = $this->getLateMinutes($rule);

        $attendance->update([
            'checkin_at' => now(),
            'checkin_lat' => $latitude,
            'checkin_lng' => $longitude,
            'checkin_accuracy' => $accuracy,
            'checkin_selfie_path' => $selfiePath,
            'device_info' => $deviceInfo,
            'is_checkin_late' => $isLate,
            'late_minutes' => $lateMinutes,
            'status' => $isLate ? 'late' : 'present',
            'checkin_note' => $isLate ? "Terlambat {$lateMinutes} menit" : 'Tepat waktu',
        ]);

        return [
            'success' => true,
            'message' => $isLate ? "Check-in berhasil (TERLAMBAT {$lateMinutes} menit)" : 'Check-in berhasil',
            'data' => [
                'is_late' => $isLate,
                'late_minutes' => $lateMinutes,
                'checkin_time' => $attendance->checkin_at->format('H:i:s'),
                'status' => $attendance->status
            ]
        ];
    }

    /**
     * Process check-out with selfie
     */
    public function processCheckOut(Employee $employee, AttendanceRule $rule, $latitude, $longitude, $accuracy, $selfiePath, $deviceInfo = null)
    {
        // Get today's attendance
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        if (!$attendance) {
            return [
                'success' => false,
                'message' => 'Anda belum melakukan check-in hari ini.'
            ];
        }

        if ($attendance->checkout_at) {
            return [
                'success' => false,
                'message' => 'Anda sudah melakukan check-out hari ini.'
            ];
        }

        // Validate time window
        if (!$this->isValidCheckOutTime($rule)) {
            return [
                'success' => false,
                'message' => "Waktu check-out belum dibuka atau sudah berakhir. Waktu: {$rule->checkout_start_time} - {$rule->checkout_end_time}"
            ];
        }

        // Validate GPS if required
        if ($rule->require_gps) {
            $gpsValidation = $this->validateGpsLocation($latitude, $longitude, $rule);
            if (!$gpsValidation['success']) {
                return $gpsValidation;
            }
        }

        $attendance->update([
            'checkout_at' => now(),
            'checkout_lat' => $latitude,
            'checkout_lng' => $longitude,
            'checkout_accuracy' => $accuracy,
            'checkout_selfie_path' => $selfiePath,
            'checkout_note' => 'Checkout berhasil',
        ]);

        return [
            'success' => true,
            'message' => 'Check-out berhasil',
            'data' => [
                'checkout_time' => $attendance->checkout_at->format('H:i:s'),
            ]
        ];
    }
}
