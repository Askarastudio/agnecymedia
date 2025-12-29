@extends('layouts.app')

@section('title', 'Tambah Komponen Payroll')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Tambah Komponen Payroll Baru</h2>
    </div>

    <form action="{{ route('payroll-components.store') }}" method="POST" class="p-6">
        @csrf

        <!-- Nama Komponen -->
        <div class="mb-6">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Komponen <span class="text-red-600">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" 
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
                <option value="earning" @selected(old('type') === 'earning')>Pendapatan (Ditambahkan)</option>
                <option value="deduction" @selected(old('type') === 'deduction')>Potongan (Dikurangi)</option>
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
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('description') }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Simpan
            </button>
            <a href="{{ route('payroll-components.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
