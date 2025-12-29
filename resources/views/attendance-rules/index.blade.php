@extends('layouts.app')

@section('title', 'Aturan Absensi Departemen')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Aturan Absensi per Departemen</h2>
            @can('create', App\Models\AttendanceRule::class)
            <a href="{{ route('attendance-rules.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                Tambah Aturan
            </a>
            @endcan
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Departemen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-in</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-out</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Radius GPS</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Selfie</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($rules as $rule)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-gray-900">{{ $rule->department->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $rule->checkin_start_time }} - {{ $rule->checkin_end_time }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $rule->checkout_start_time }} - {{ $rule->checkout_end_time }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">
                            {{ $rule->gps_radius_meters }}m
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($rule->require_selfie)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Wajib</span>
                        @else
                            <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">Opsional</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($rule->is_active)
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-semibold">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <div class="flex gap-2">
                            @can('update', $rule)
                            <a href="{{ route('attendance-rules.edit', $rule) }}" class="text-indigo-600 hover:text-indigo-900">
                                <x-app-icon name="pencil" class="w-4 h-4" />
                            </a>
                            @endcan
                            @can('delete', $rule)
                            <form action="{{ route('attendance-rules.destroy', $rule) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin akan menghapus?')">
                                    <x-app-icon name="trash-2" class="w-4 h-4" />
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($rules->isEmpty())
        <div class="text-center py-8">
            <p class="text-gray-500">Belum ada aturan absensi. <a href="{{ route('attendance-rules.create') }}" class="text-indigo-600 hover:text-indigo-900 font-semibold">Tambah sekarang</a></p>
        </div>
        @endif
    </div>
</div>
@endsection
