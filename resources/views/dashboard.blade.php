@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <div class="mt-3 sm:mt-0">
            <span class="text-sm text-gray-500">{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Total Employees -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Total Karyawan Aktif</dt>
                <dd class="mt-1 text-3xl font-semibold text-gray-900">{{ $totalEmployees }}</dd>
            </div>
        </div>

        <!-- Present Today -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Hadir Hari Ini</dt>
                <dd class="mt-1 text-3xl font-semibold text-green-600">{{ $presentToday }}</dd>
            </div>
        </div>

        <!-- Late Today -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Terlambat Hari Ini</dt>
                <dd class="mt-1 text-3xl font-semibold text-yellow-600">{{ $lateToday }}</dd>
            </div>
        </div>

        <!-- Payroll This Month -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <dt class="text-sm font-medium text-gray-500 truncate">Payroll Bulan Ini</dt>
                <dd class="mt-1 text-xl font-semibold text-blue-600">Rp {{ number_format($totalPayroll, 0, ',', '.') }}</dd>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Data -->
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <!-- Attendance Chart -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Grafik Absensi (7 Hari Terakhir)</h3>
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Absensi Terbaru Hari Ini</h3>
                <div class="overflow-y-auto" style="max-height: 300px;">
                    @forelse($recentAttendances as $attendance)
                        <div class="flex items-center justify-between py-3 border-b border-gray-200 last:border-0">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $attendance->employee->full_name }}</p>
                                <p class="text-xs text-gray-500">{{ $attendance->employee->employee_code }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-900">{{ $attendance->checkin_at?->format('H:i') ?? '-' }}</p>
                                <span class="badge {{ $attendance->status_badge }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center py-4">Belum ada absensi hari ini</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @can('employee.create')
                    <a href="{{ route('employees.create') }}" class="btn-primary justify-center inline-flex items-center">
                        <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                        Tambah Karyawan
                    </a>
                @endcan

                @can('attendance.qr.generate')
                    <a href="{{ route('qr-sessions.create') }}" class="btn-success justify-center inline-flex items-center">
                        <x-app-icon name="camera" class="w-5 h-5 mr-2" />
                        Generate QR
                    </a>
                @endcan

                @can('payroll.generate')
                    <a href="{{ route('payroll-periods.create') }}" class="btn-warning justify-center inline-flex items-center">
                        <x-app-icon name="banknotes" class="w-5 h-5 mr-2" />
                        Proses Payroll
                    </a>
                @endcan

                <a href="{{ route('attendances.index') }}" class="btn-secondary justify-center inline-flex items-center">
                    <x-app-icon name="clipboard-document" class="w-5 h-5 mr-2" />
                    Lihat Absensi
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('attendanceChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Hadir',
                    data: {!! json_encode($chartPresent) !!},
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Terlambat',
                    data: {!! json_encode($chartLate) !!},
                    borderColor: 'rgb(234, 179, 8)',
                    backgroundColor: 'rgba(234, 179, 8, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Alpha',
                    data: {!! json_encode($chartAbsent) !!},
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
