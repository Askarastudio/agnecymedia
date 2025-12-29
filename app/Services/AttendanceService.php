<?php

namespace App\Services;

use App\Models\OfficeLocation;
use App\Models\AttendanceQrSession;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceService
{
    public function validateQrCode(string $qrCode)
    {
        $session = AttendanceQrSession::where('code', $qrCode)
            ->where('is_active', true)
            ->whereDate('session_date', today())
            ->first();

        if (!$session) {
            return [
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah kadaluarsa.'
            ];
        }

        if (!$session->isActive()) {
            return [
                'success' => false,
                'message' => 'QR Code belum aktif atau sudah berakhir.'
            ];
        }

        return [
            'success' => true,
            'session' => $session
        ];
    }

    public function validateLocation($latitude, $longitude, OfficeLocation $location)
    {
        $isWithinRadius = $location->isWithinRadius($latitude, $longitude);

        if (!$isWithinRadius) {
            return [
                'success' => false,
                'message' => 'Anda berada di luar radius kantor (' . $location->radius_meters . ' meter).'
            ];
        }

        return [
            'success' => true
        ];
    }

    public function checkIn(Employee $employee, AttendanceQrSession $session, $latitude, $longitude, $accuracy, $deviceInfo = null)
    {
        // Check if already checked in today
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->where('session_id', $session->id)
            ->whereDate('attendance_date', today())
            ->first();

        if ($existingAttendance && $existingAttendance->checkin_at) {
            return [
                'success' => false,
                'message' => 'Anda sudah melakukan check-in hari ini.'
            ];
        }

        // Validate location
        $locationValidation = $this->validateLocation($latitude, $longitude, $session->location);
        if (!$locationValidation['success']) {
            return $locationValidation;
        }

        // Determine status (present or late)
        $status = 'present';
        $workStartTime = Carbon::parse($session->start_time);
        $now = now();

        if ($now->greaterThan($workStartTime)) {
            $status = 'late';
        }

        // Create or update attendance
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'session_id' => $session->id,
                'attendance_date' => today(),
            ],
            [
                'checkin_at' => now(),
                'status' => $status,
                'checkin_lat' => $latitude,
                'checkin_lng' => $longitude,
                'checkin_accuracy' => $accuracy,
                'device_info' => $deviceInfo,
            ]
        );

        return [
            'success' => true,
            'message' => 'Check-in berhasil!',
            'attendance' => $attendance,
            'status' => $status
        ];
    }

    public function checkOut(Employee $employee, AttendanceQrSession $session, $latitude, $longitude, $accuracy, $deviceInfo = null)
    {
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('session_id', $session->id)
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

        // Validate location
        $locationValidation = $this->validateLocation($latitude, $longitude, $session->location);
        if (!$locationValidation['success']) {
            return $locationValidation;
        }

        $attendance->update([
            'checkout_at' => now(),
            'checkout_lat' => $latitude,
            'checkout_lng' => $longitude,
            'checkout_accuracy' => $accuracy,
        ]);

        return [
            'success' => true,
            'message' => 'Check-out berhasil!',
            'attendance' => $attendance
        ];
    }
}
