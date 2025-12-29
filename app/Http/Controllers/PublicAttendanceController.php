<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\AttendanceRule;
use App\Services\AttendanceSelfieService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicAttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceSelfieService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
        // No middleware - public access
    }

    /**
     * Show public attendance form
     */
    public function form()
    {
        return view('public.attendance-form');
    }

    /**
     * Verify employee by ID
     */
    public function verifyEmployee(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|string',
        ]);

        $employee = Employee::where('employee_code', $request->employee_id)
            ->where('is_active', true)
            ->with('department.attendanceRule')
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'ID Karyawan tidak ditemukan atau tidak aktif'
            ], 404);
        }

        if (!$employee->department->attendanceRule) {
            return response()->json([
                'success' => false,
                'message' => 'Aturan absensi belum dikonfigurasi untuk departemen Anda'
            ], 422);
        }

        $rule = $employee->department->attendanceRule;

        return response()->json([
            'success' => true,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->full_name,
                'code' => $employee->employee_code,
                'department' => $employee->department->name,
                'photo_path' => $employee->photo_path
            ],
            'attendance_rule' => [
                'checkin_start_time' => $rule->checkin_start_time,
                'checkin_end_time' => $rule->checkin_end_time,
                'checkout_start_time' => $rule->checkout_start_time,
                'checkout_end_time' => $rule->checkout_end_time,
                'require_gps' => $rule->require_gps,
                'gps_radius_meters' => $rule->gps_radius_meters,
                'require_selfie' => $rule->require_selfie,
            ]
        ]);
    }

    /**
     * Get current attendance status for employee
     */
    public function getStatus(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
        ]);

        $employee = Employee::find($request->employee_id);
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Karyawan tidak ditemukan'], 404);
        }

        $attendance = $employee->attendances()
            ->whereDate('attendance_date', today())
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => true,
                'status' => 'not-checked-in',
                'message' => 'Belum melakukan check-in'
            ]);
        }

        return response()->json([
            'success' => true,
            'status' => $attendance->checkout_at ? 'checked-out' : 'checked-in',
            'checkin_at' => $attendance->checkin_at?->format('H:i:s'),
            'checkout_at' => $attendance->checkout_at?->format('H:i:s'),
            'is_late' => $attendance->is_checkin_late,
            'late_minutes' => $attendance->late_minutes,
        ]);
    }

    /**
     * Process attendance check-in with selfie
     */
    public function processCheckIn(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
            'selfie_image' => 'required|string', // base64 image
        ]);

        $employee = Employee::where('id', $request->employee_id)
            ->where('is_active', true)
            ->with('department.attendanceRule')
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan atau tidak aktif'
            ], 404);
        }

        $rule = $employee->department->attendanceRule;
        if (!$rule) {
            return response()->json([
                'success' => false,
                'message' => 'Aturan absensi tidak dikonfigurasi'
            ], 422);
        }

        try {
            // Save selfie
            $selfiePath = $this->saveSelfieImage($request->selfie_image, $employee->id, 'checkin');

            // Collect device info
            $deviceInfo = json_encode([
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
            ]);

            // Process check-in
            $result = $this->attendanceService->processCheckIn(
                $employee,
                $rule,
                $request->latitude,
                $request->longitude,
                $request->accuracy,
                $selfiePath,
                $deviceInfo
            );

            return response()->json($result, $result['success'] ? 200 : 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process attendance check-out with selfie
     */
    public function processCheckOut(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|integer',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
            'selfie_image' => 'required|string', // base64 image
        ]);

        $employee = Employee::where('id', $request->employee_id)
            ->where('is_active', true)
            ->with('department.attendanceRule')
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan atau tidak aktif'
            ], 404);
        }

        $rule = $employee->department->attendanceRule;
        if (!$rule) {
            return response()->json([
                'success' => false,
                'message' => 'Aturan absensi tidak dikonfigurasi'
            ], 422);
        }

        try {
            // Save selfie
            $selfiePath = $this->saveSelfieImage($request->selfie_image, $employee->id, 'checkout');

            // Collect device info
            $deviceInfo = json_encode([
                'user_agent' => $request->userAgent(),
                'ip_address' => $request->ip(),
            ]);

            // Process check-out
            $result = $this->attendanceService->processCheckOut(
                $employee,
                $rule,
                $request->latitude,
                $request->longitude,
                $request->accuracy,
                $selfiePath,
                $deviceInfo
            );

            return response()->json($result, $result['success'] ? 200 : 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save base64 selfie image
     */
    private function saveSelfieImage($base64Image, $employeeId, $type = 'checkin')
    {
        // Remove data:image/jpeg;base64, prefix
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $base64Image);
        $image = base64_decode($image);

        $filename = "selfie_{$employeeId}_{$type}_" . now()->format('YmdHis') . '.jpg';
        $path = "attendance-selfies/" . date('Y/m/d');

        Storage::disk('public')->put($path . '/' . $filename, $image);

        return 'attendance-selfies/' . date('Y/m/d') . '/' . $filename;
    }
}
