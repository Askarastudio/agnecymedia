@extends('layouts.app')

@section('title', 'Manajemen Absensi')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Absensi</h2>
            @can('attendance.scan')
            <a href="{{ route('attendance.scan') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="camera" class="w-5 h-5 mr-2" />
                Scan Absensi
            </a>
            @endcan
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="p-6 bg-gray-50 border-b border-gray-200">
        <form action="{{ route('attendances.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian Karyawan</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama atau ID..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Absensi</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Semua --</option>
                    <option value="check-in" @selected(request('type') === 'check-in')>Check In</option>
                    <option value="check-out" @selected(request('type') === 'check-out')>Check Out</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="magnifying-glass" class="w-5 h-5 mr-2" />
                    Cari
                </button>
                <a href="{{ route('attendances.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($attendances as $attendance)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $attendance->employee->full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $attendance->employee->employee_code }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-600">{{ $attendance->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm font-medium text-gray-900">{{ $attendance->created_at->format('H:i:s') }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($attendance->type === 'check-in')
                            <span class="badge bg-green-100 text-green-800">
                                <x-app-icon name="check" class="w-4 h-4 inline mr-1" />
                                Check In
                            </span>
                        @else
                            <span class="badge bg-red-100 text-red-800">
                                <x-app-icon name="x-mark" class="w-4 h-4 inline mr-1" />
                                Check Out
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-600">{{ $attendance->location ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        @can('attendance.delete')
                        <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus absensi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <x-app-icon name="trash" class="w-5 h-5" />
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        <x-app-icon name="document" class="mx-auto h-12 w-12 text-gray-400 mb-2" />
                        <p>Tidak ada data absensi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($attendances->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $attendances->links() }}
    </div>
    @endif
</div>
@endsection
