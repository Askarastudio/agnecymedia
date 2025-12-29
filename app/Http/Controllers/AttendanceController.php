<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceQrSession;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index(Request $request)
    {
        $query = Attendance::with(['employee', 'session']);

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Filter by date range
        if ($startDate = $request->get('start_date')) {
            $query->where('attendance_date', '>=', $startDate);
        }

        if ($endDate = $request->get('end_date')) {
            $query->where('attendance_date', '<=', $endDate);
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Filter by employee
        if ($employeeId = $request->get('employee_id')) {
            $query->where('employee_id', $employeeId);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'attendance_date');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        // Pagination
        $perPage = $request->get('per_page', 25);
        $attendances = $query->paginate($perPage)->withQueryString();

        $employees = Employee::active()->get();

        return view('attendances.index', compact('attendances', 'employees'));
    }

    public function scan()
    {
        // Page untuk scan QR Code
        return view('attendances.scan');
    }

    public function validateQrCode(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $session = AttendanceQrSession::where('code', $request->qr_code)
            ->where('is_active', true)
            ->whereDate('session_date', today())
            ->with('location')
            ->first();

        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah kadaluarsa.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'session' => $session,
            'message' => 'QR Code valid'
        ]);
    }

    public function processScan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
            'employee_code' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
            'action' => 'required|in:checkin,checkout',
        ]);

        // Validate QR Code
        $qrValidation = $this->attendanceService->validateQrCode($request->qr_code);
        if (!$qrValidation['success']) {
            return response()->json($qrValidation, 422);
        }

        $session = $qrValidation['session'];

        // Find employee
        $employee = Employee::where('employee_code', $request->employee_code)
            ->where('is_active', true)
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Kode karyawan tidak valid atau tidak aktif.'
            ], 422);
        }

        // Collect device info
        $deviceInfo = json_encode([
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
        ]);

        // Process check-in or check-out
        if ($request->action === 'checkin') {
            $result = $this->attendanceService->checkIn(
                $employee,
                $session,
                $request->latitude,
                $request->longitude,
                $request->accuracy,
                $deviceInfo
            );
        } else {
            $result = $this->attendanceService->checkOut(
                $employee,
                $session,
                $request->latitude,
                $request->longitude,
                $request->accuracy,
                $deviceInfo
            );
        }

        if ($result['success']) {
            return response()->json($result);
        }

        return response()->json($result, 422);
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['employee', 'session.location']);
        return view('attendances.show', compact('attendance'));
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}
