@extends('layouts.app')

@section('title', 'Edit Sesi QR')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Edit Sesi QR Absensi</h2>
    </div>

    <form action="{{ route('qr-sessions.update', $qrSession) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Lokasi Kantor -->
            <div>
                <label for="location_id" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kantor <span class="text-red-600">*</span></label>
                <select id="location_id" name="location_id" required
                        class="w-full px-4 py-2 border @error('location_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($officeLocations as $location)
                        <option value="{{ $location->id }}" @selected(old('location_id', $qrSession->location_id) == $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
                @error('location_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Sesi -->
            <div>
                <label for="session_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sesi <span class="text-red-600">*</span></label>
                <input type="date" id="session_date" name="session_date" value="{{ old('session_date', $qrSession->session_date->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border @error('session_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('session_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Mulai -->
            <div>
                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-600">*</span></label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', substr($qrSession->start_time, 0, 5)) }}" required
                       class="w-full px-4 py-2 border @error('start_time') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('start_time')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Waktu Selesai -->
            <div>
                <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai <span class="text-red-600">*</span></label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', substr($qrSession->end_time, 0, 5)) }}" required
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
                    <option value="both" @selected(old('type', $qrSession->type) === 'both')>Check-in & Check-out</option>
                    <option value="checkin" @selected(old('type', $qrSession->type) === 'checkin')>Check-in Saja</option>
                    <option value="checkout" @selected(old('type', $qrSession->type) === 'checkout')>Check-out Saja</option>
                </select>
                @error('type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <div class="flex items-center">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="h-5 w-5 text-blue-600 border-gray-300 rounded" @checked(old('is_active', $qrSession->is_active))>
                    <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">Aktif</label>
                </div>
            </div>
        </div>

        <!-- Info Absensi -->
        @if(($qrSession->attendances_count ?? 0) > 0)
        <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <p class="text-sm text-green-800">
                <x-app-icon name="check" class="w-5 h-5 inline mr-2" />
                Sesi ini memiliki {{ $qrSession->attendances_count }} absensi yang tercatat.
            </p>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div class="flex gap-4 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Update
            </button>
            <a href="{{ route('qr-sessions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
