@extends('layouts.app')

@section('title', 'Tambah Aturan Absensi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Tambah Aturan Absensi Baru</h2>
        </div>

        <form action="{{ route('attendance-rules.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <!-- Department Selection -->
            <div>
                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Departemen <span class="text-red-500">*</span></label>
                <select name="department_id" id="department_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('department_id') border-red-500 @enderror">
                    <option value="">Pilih Departemen</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Check-in Times -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Waktu Check-in</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="checkin_start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="checkin_start_time" id="checkin_start_time" 
                            value="{{ old('checkin_start_time', '06:00') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('checkin_start_time') border-red-500 @enderror">
                        @error('checkin_start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="checkin_end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="checkin_end_time" id="checkin_end_time" 
                            value="{{ old('checkin_end_time', '08:00') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('checkin_end_time') border-red-500 @enderror">
                        @error('checkin_end_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Karyawan yang check-in setelah jam berakhir akan otomatis ditandai sebagai "Terlambat"</p>
            </div>

            <!-- Check-out Times -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Waktu Check-out</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="checkout_start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="checkout_start_time" id="checkout_start_time" 
                            value="{{ old('checkout_start_time', '16:30') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('checkout_start_time') border-red-500 @enderror">
                        @error('checkout_start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="checkout_end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="checkout_end_time" id="checkout_end_time" 
                            value="{{ old('checkout_end_time', '18:00') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('checkout_end_time') border-red-500 @enderror">
                        @error('checkout_end_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- GPS Settings -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan GPS</h3>
                <div class="space-y-4">
                    <div>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="require_gps" value="1" @checked(old('require_gps', true)) class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-gray-700 font-medium">Wajib Gunakan GPS</span>
                        </label>
                        <p class="text-sm text-gray-500 ml-7 mt-1">Tolak absensi jika GPS tidak diaktifkan atau di luar radius</p>
                    </div>

                    <div>
                        <label for="gps_radius_meters" class="block text-sm font-medium text-gray-700 mb-2">Radius Lokasi (meter) <span class="text-red-500">*</span></label>
                        <input type="number" name="gps_radius_meters" id="gps_radius_meters" 
                            value="{{ old('gps_radius_meters', 100) }}" 
                            min="10" max="10000" step="10"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('gps_radius_meters') border-red-500 @enderror">
                        <p class="text-sm text-gray-500 mt-1">Jarak maksimal dari kantor untuk absensi diterima</p>
                        @error('gps_radius_meters')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Selfie Settings -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan Foto Selfie</h3>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="require_selfie" value="1" @checked(old('require_selfie', true)) class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="text-gray-700 font-medium">Wajib Upload Foto Selfie</span>
                </label>
                <p class="text-sm text-gray-500 ml-7 mt-1">Karyawan harus mengambil foto selfie saat absensi</p>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-6 border-t">
                <a href="{{ route('attendance-rules.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">Simpan Aturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
