@extends('layouts.app')

@section('title', 'Detail Sesi QR')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- QR Code Section -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">{{ $qrSession->code }}</h2>
                    <p class="text-sm text-gray-600">{{ $qrSession->location->name ?? '-' }}</p>
                </div>
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $qrSession->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $qrSession->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            
            <div class="bg-gray-50 p-8 rounded-lg flex items-center justify-center mb-6">
                <div class="text-center">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(300)->generate($qrSession->code) !!}
                    <p class="text-sm text-gray-600 mt-4 font-mono">{{ $qrSession->code }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $qrSession->session_date->format('d M Y') }}</p>
                </div>
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-600">Waktu</p>
                    <p class="text-lg font-semibold text-gray-900">{{ substr($qrSession->start_time, 0, 5) }} - {{ substr($qrSession->end_time, 0, 5) }}</p>
                </div>
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-600">Tipe</p>
                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($qrSession->type) }}</p>
                </div>
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-600">Dibuat Oleh</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $qrSession->creator->name ?? '-' }}</p>
                </div>
            </div>

            <div class="flex gap-4">
                @can('qr-session.edit')
                <a href="{{ route('qr-sessions.edit', $qrSession) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="pencil-square" class="w-5 h-5 mr-2" />
                    Edit
                </a>
                @endcan
                <a href="{{ route('qr-sessions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                    Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Attendance Stats -->
    <div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Absensi</h3>
            
            <div class="space-y-4">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-sm text-green-600 mb-1">Total Hadir</p>
                    <p class="text-3xl font-bold text-green-700">{{ $qrSession->attendances_count ?? 0 }}</p>
                </div>

                <div class="text-sm text-gray-600">
                    <p class="mb-2"><strong>Waktu Dibuat:</strong></p>
                    <p>{{ $qrSession->created_at->format('d M Y H:i') }}</p>
                </div>

                @if($qrSession->status === 'active')
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-700">
                        <x-app-icon name="information" class="w-5 h-5 inline mr-1" />
                        Sesi masih aktif dan siap menerima absensi.
                    </p>
                </div>
                @else
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <p class="text-sm text-gray-700">
                        <x-app-icon name="x-mark" class="w-5 h-5 inline mr-1" />
                        Sesi telah ditutup.
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Attendance List -->
<div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Absensi</h3>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Absensi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($qrSession->attendances as $attendance)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $attendance->employee->full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $attendance->employee->employee_code }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-900">{{ $attendance->created_at->format('H:i:s') }}</p>
                        <p class="text-xs text-gray-500">{{ $attendance->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-600">{{ $attendance->location ?? '-' }}</p>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                        <x-app-icon name="document" class="mx-auto h-12 w-12 text-gray-400 mb-2" />
                        <p>Belum ada absensi untuk sesi ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
