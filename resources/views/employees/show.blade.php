@extends('layouts.app')

@section('title', 'Detail Karyawan')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">{{ $employee->full_name }}</h2>
                    <p class="text-gray-600">{{ $employee->employee_code }}</p>
                </div>
                <div class="flex gap-2">
                    @can('employee.edit')
                    <a href="{{ route('employees.edit', $employee) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <x-app-icon name="pencil-square" class="w-5 h-5 mr-2" />
                        Edit
                    </a>
                    @endcan
                    <a href="{{ route('employees.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Personal Info -->
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">NIK</label>
                    <p class="text-gray-900">{{ $employee->nik ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">NPWP</label>
                    <p class="text-gray-900">{{ $employee->npwp ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                    <p class="text-gray-900">{{ $employee->email ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Telepon</label>
                    <p class="text-gray-900">{{ $employee->phone ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Tempat, Tanggal Lahir</label>
                    <p class="text-gray-900">
                        @if($employee->place_of_birth || $employee->date_of_birth)
                            {{ $employee->place_of_birth ?: '-' }}{{ $employee->date_of_birth ? ', ' . $employee->date_of_birth->format('d M Y') : '' }}
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Jenis Kelamin</label>
                    <p class="text-gray-900">
                        @if($employee->gender === 'male')
                            Laki-laki
                        @elseif($employee->gender === 'female')
                            Perempuan
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status Pernikahan</label>
                    <p class="text-gray-900">
                        @if($employee->marital_status === 'single')
                            Lajang
                        @elseif($employee->marital_status === 'married')
                            Menikah
                        @elseif($employee->marital_status === 'divorced')
                            Cerai
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $employee->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $employee->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
                    <p class="text-gray-900">{{ $employee->address ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Employment Info -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kepegawaian</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Perusahaan</label>
                    <p class="text-gray-900">{{ $employee->company->name ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Departemen</label>
                    <p class="text-gray-900">{{ $employee->department->name ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Posisi</label>
                    <p class="text-gray-900">{{ $employee->position->name ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi Kantor</label>
                    <p class="text-gray-900">{{ $employee->officeLocation->name ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Bergabung</label>
                    <p class="text-gray-900">{{ $employee->join_date ? $employee->join_date->format('d M Y') : '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status Kepegawaian</label>
                    <p class="text-gray-900">
                        @if($employee->employment_status === 'permanent')
                            Tetap
                        @elseif($employee->employment_status === 'contract')
                            Kontrak
                        @elseif($employee->employment_status === 'intern')
                            Magang
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Gaji Pokok</label>
                    <p class="text-gray-900">Rp {{ number_format($employee->base_salary, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Banking Info -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Rekening Bank</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Bank</label>
                    <p class="text-gray-900">{{ $employee->bank_name ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Pemilik Rekening</label>
                    <p class="text-gray-900">{{ $employee->bank_account_name ?: '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nomor Rekening</label>
                    <p class="text-gray-900">{{ $employee->bank_account_number ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    @if($employee->attendances && $employee->attendances->count() > 0)
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Riwayat Absensi Terakhir</h3>
                @can('attendance.view')
                <a href="{{ route('attendances.index', ['employee_id' => $employee->id]) }}" class="text-blue-600 hover:text-blue-800">
                    Lihat Semua
                </a>
                @endcan
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($employee->attendances->take(10) as $attendance)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $attendance->date ? $attendance->date->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $attendance->clock_in ? $attendance->clock_in->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $attendance->officeLocation->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                @if($attendance->status === 'present') bg-green-100 text-green-800
                                @elseif($attendance->status === 'late') bg-yellow-100 text-yellow-800
                                @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Notes -->
    @if($employee->notes)
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Catatan</h3>
            <p class="text-gray-900 whitespace-pre-line">{{ $employee->notes }}</p>
        </div>
    </div>
    @endif
</div>
@endsection
