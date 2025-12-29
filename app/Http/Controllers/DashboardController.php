<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\PayrollPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $thisMonth = now()->format('Y-m');

        // Total Karyawan Aktif
        $totalEmployees = Employee::active()->count();

        // Attendance Today Stats
        $attendanceToday = Attendance::whereDate('attendance_date', $today)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $presentToday = $attendanceToday['present'] ?? 0;
        $lateToday = $attendanceToday['late'] ?? 0;
        $leaveToday = ($attendanceToday['leave'] ?? 0) + ($attendanceToday['sick'] ?? 0);

        // Payroll This Month
        $payrollThisMonth = PayrollPeriod::whereYear('start_date', now()->year)
            ->whereMonth('start_date', now()->month)
            ->with('payrollItems')
            ->first();

        $totalPayroll = $payrollThisMonth ? $payrollThisMonth->payrollItems()->sum('net_salary') : 0;

        // Attendance Chart Data (Last 7 Days)
        $attendanceChart = Attendance::whereBetween('attendance_date', [now()->subDays(6), $today])
            ->select(
                DB::raw('DATE(attendance_date) as date'),
                'status',
                DB::raw('count(*) as total')
            )
            ->groupBy('date', 'status')
            ->get()
            ->groupBy('date');

        $chartLabels = [];
        $chartPresent = [];
        $chartLate = [];
        $chartAbsent = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d M');
            
            $dayData = $attendanceChart->get($date, collect());
            $chartPresent[] = $dayData->where('status', 'present')->sum('total');
            $chartLate[] = $dayData->where('status', 'late')->sum('total');
            $chartAbsent[] = $dayData->where('status', 'absent')->sum('total');
        }

        // Recent Attendance
        $recentAttendances = Attendance::with('employee')
            ->whereDate('attendance_date', $today)
            ->latest('checkin_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalEmployees',
            'presentToday',
            'lateToday',
            'leaveToday',
            'totalPayroll',
            'chartLabels',
            'chartPresent',
            'chartLate',
            'chartAbsent',
            'recentAttendances'
        ));
    }
}
