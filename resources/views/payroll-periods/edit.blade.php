@extends('layouts.app')

@section('title', 'Edit Periode Payroll')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Edit Periode Payroll</h2>
    </div>

    <form action="{{ route('payroll-periods.update', $payrollPeriod) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <!-- Nama Periode -->
        <div class="mb-6">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Periode <span class="text-red-600">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $payrollPeriod->name) }}" 
                   placeholder="Contoh: Januari 2024, Gaji Desember 2023" required
                   class="w-full px-4 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tanggal Mulai -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai <span class="text-red-600">*</span></label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $payrollPeriod->start_date->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border @error('start_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('start_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Akhir -->
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir <span class="text-red-600">*</span></label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $payrollPeriod->end_date->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border @error('end_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('end_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Status Aktif -->
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $payrollPeriod->is_active)) class="rounded border-gray-300 focus:ring-2 focus:ring-blue-500">
                <span class="ml-2 text-sm font-medium text-gray-700">Jadikan Periode Aktif</span>
            </label>
        </div>

        <!-- Catatan -->
        <div class="mb-6">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea id="notes" name="notes" rows="3"
                      placeholder="Catatan tambahan untuk periode ini..."
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes', $payrollPeriod->notes) }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Update
            </button>
            <a href="{{ route('payroll-periods.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
