<?php

namespace App\Http\Controllers;

use App\Models\AttendanceQrSession;
use Illuminate\Http\Request;

class AttendanceQrSessionController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:qr-session.view', ['only' => ['index', 'show']]);
        $this->middleware('can:qr-session.create', ['only' => ['create', 'store']]);
        $this->middleware('can:qr-session.edit', ['only' => ['edit', 'update']]);
        $this->middleware('can:qr-session.delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = AttendanceQrSession::with(['location', 'creator']);

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        $qrSessions = $query->withCount('attendances')
                           ->orderByDesc('session_date')
                           ->orderByDesc('created_at')
                           ->paginate(10);

        $officeLocations = \App\Models\OfficeLocation::active()->get();

        return view('qr-sessions.index', compact('qrSessions', 'officeLocations'));
    }

    public function create()
    {
        $officeLocations = \App\Models\OfficeLocation::active()->get();
        return view('qr-sessions.create', compact('officeLocations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:office_locations,id',
            'session_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'type' => 'required|in:checkin,checkout,both',
        ]);

        $validated['code'] = $this->generateQrCode();
        $validated['is_active'] = true;
        $validated['created_by'] = auth()->id();

        AttendanceQrSession::create($validated);

        return redirect()->route('qr-sessions.index')
                       ->with('success', 'Sesi QR berhasil dibuat');
    }

    private function generateQrCode()
    {
        do {
            $code = 'QR' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        } while (AttendanceQrSession::where('code', $code)->exists());

        return $code;
    }

    public function show(AttendanceQrSession $qrSession)
    {
        $qrSession->load(['location', 'creator', 'attendances.employee']);
        return view('qr-sessions.show', compact('qrSession'));
    }

    public function edit(AttendanceQrSession $qrSession)
    {
        $officeLocations = \App\Models\OfficeLocation::active()->get();
        return view('qr-sessions.edit', compact('qrSession', 'officeLocations'));
    }

    public function update(Request $request, AttendanceQrSession $qrSession)
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:office_locations,id',
            'session_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'type' => 'required|in:checkin,checkout,both',
            'is_active' => 'boolean',
        ]);

        $qrSession->update($validated);

        return redirect()->route('qr-sessions.index')
                       ->with('success', 'Sesi QR berhasil diperbarui');
    }

    public function destroy(AttendanceQrSession $qrSession)
    {
        $qrSession->delete();

        return redirect()->route('qr-sessions.index')
                       ->with('success', 'Sesi QR berhasil dihapus');
    }
}
