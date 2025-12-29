@extends('layouts.app')

@section('title', 'Edit Komponen Payroll')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Edit Komponen Payroll</h2>
    </div>

    <form action="{{ route('payroll-components.update', $payrollComponent) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <!-- Nama Komponen -->
        <div class="mb-6">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Komponen <span class="text-red-600">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $payrollComponent->name) }}" 
                   placeholder="Contoh: Gaji Pokok, Tunjangan Makan, Pajak PPh" required
                   class="w-full px-4 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tipe Komponen -->
        <div class="mb-6">
            <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipe <span class="text-red-600">*</span></label>
            <select id="type" name="type" required
                    class="w-full px-4 py-2 border @error('type') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">-- Pilih Tipe --</option>
                <option value="earning" @selected(old('type', $payrollComponent->type) === 'earning')>Pendapatan (Ditambahkan)</option>
                <option value="deduction" @selected(old('type', $payrollComponent->type) === 'deduction')>Potongan (Dikurangi)</option>
            </select>
            @error('type')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
            <textarea id="description" name="description" rows="3"
                      placeholder="Deskripsi komponen payroll..."
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description', $payrollComponent->description) }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Update
            </button>
            <a href="{{ route('payroll-components.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
