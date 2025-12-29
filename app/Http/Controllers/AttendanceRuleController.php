<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRule;
use App\Models\Department;
use Illuminate\Http\Request;

class AttendanceRuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:attendance-rule.view');
    }

    public function index()
    {
        $rules = AttendanceRule::with('department')->get();
        $departments = Department::all();

        return view('attendance-rules.index', compact('rules', 'departments'));
    }

    public function create()
    {
        $this->authorize('create', AttendanceRule::class);
        
        $departments = Department::whereNotIn('id', AttendanceRule::pluck('department_id'))->get();

        return view('attendance-rules.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', AttendanceRule::class);
        
        $validated = $request->validate([
            'department_id' => 'required|unique:attendance_rules',
            'checkin_start_time' => 'required|date_format:H:i',
            'checkin_end_time' => 'required|date_format:H:i|after:checkin_start_time',
            'checkout_start_time' => 'required|date_format:H:i',
            'checkout_end_time' => 'required|date_format:H:i|after:checkout_start_time',
            'require_gps' => 'boolean',
            'gps_radius_meters' => 'required|numeric|min:10|max:10000',
            'require_selfie' => 'boolean',
        ]);

        AttendanceRule::create($validated);

        return redirect()->route('attendance-rules.index')
            ->with('success', 'Aturan absensi berhasil dibuat');
    }

    public function edit(AttendanceRule $attendanceRule)
    {
        $this->authorize('update', $attendanceRule);
        
        $departments = Department::all();

        return view('attendance-rules.edit', compact('attendanceRule', 'departments'));
    }

    public function update(Request $request, AttendanceRule $attendanceRule)
    {
        $this->authorize('update', $attendanceRule);
        
        $validated = $request->validate([
            'checkin_start_time' => 'required|date_format:H:i',
            'checkin_end_time' => 'required|date_format:H:i|after:checkin_start_time',
            'checkout_start_time' => 'required|date_format:H:i',
            'checkout_end_time' => 'required|date_format:H:i|after:checkout_start_time',
            'require_gps' => 'boolean',
            'gps_radius_meters' => 'required|numeric|min:10|max:10000',
            'require_selfie' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $attendanceRule->update($validated);

        return redirect()->route('attendance-rules.index')
            ->with('success', 'Aturan absensi berhasil diperbarui');
    }

    public function destroy(AttendanceRule $attendanceRule)
    {
        $this->authorize('delete', $attendanceRule);
        
        $attendanceRule->delete();

        return redirect()->route('attendance-rules.index')
            ->with('success', 'Aturan absensi berhasil dihapus');
    }
}
