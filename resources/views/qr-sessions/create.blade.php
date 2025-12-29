@extends('layouts.app')

@section('title', 'Buat Sesi QR')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Buat Sesi QR Absensi Baru</h2>
    </div>

    <form action="{{ route('qr-sessions.store') }}" method="POST" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Lokasi Kantor -->
            <div>
                <label for="location_id" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kantor <span class="text-red-600">*</span></label>
                <select id="location_id" name="location_id" required
                        class="w-full px-4 py-2 border @error('location_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($officeLocations as $location)
                        <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
                @error('location_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Sesi -->
            <div>
                <label for="session_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sesi <span class="text-red-600">*</span></label>
                <input type="date" id="session_date" name="session_date" value="{{ old('session_date', now()->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border @error('session_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('session_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Mulai -->
            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-600">*</span></label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '07:00') }}" required
                       class="w-full px-4 py-2 border @error('start_time') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('start_time')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Selesai -->
            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai <span class="text-red-600">*</span></label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '17:00') }}" required
                       class="w-full px-4 py-2 border @error('end_time') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('end_time')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tipe -->
            <div class="md:col-span-2">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipe Absensi <span class="text-red-600">*</span></label>
                <select id="type" name="type" required
                        class="w-full px-4 py-2 border @error('type') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="both" @selected(old('type', 'both') === 'both')>Check-in & Check-out</option>
                    <option value="checkin" @selected(old('type') === 'checkin')>Check-in Saja</option>
                    <option value="checkout" @selected(old('type') === 'checkout')>Check-out Saja</option>
                </select>
                @error('type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Info -->
        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800">
                <x-app-icon name="information" class="w-5 h-5 inline mr-2" />
                QR Code akan otomatis di-generate setelah sesi dibuat. Gunakan QR Code ini untuk scan absensi karyawan.
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4 mt-6">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Buat Sesi
            </button>
            <a href="{{ route('qr-sessions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
