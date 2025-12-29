@extends('layouts.app')

@section('title', 'Edit Lokasi Kantor')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Edit Lokasi Kantor</h2>
    </div>

    <form action="{{ route('office-locations.update', $officeLocation) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="company_id" class="block text-sm font-medium text-gray-700 mb-2">Perusahaan <span class="text-red-600">*</span></label>
                <select id="company_id" name="company_id" required
                    class="w-full px-4 py-2 border @error('company_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id', $officeLocation->company_id) == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lokasi <span class="text-red-600">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $officeLocation->name) }}" placeholder="Contoh: Kantor Pusat" required
                    class="w-full px-4 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Kode Lokasi <span class="text-red-600">*</span></label>
                <input type="text" id="code" name="code" value="{{ old('code', $officeLocation->code) }}" placeholder="LOC-001" required
                    class="w-full px-4 py-2 border @error('code') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('code')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="radius_meters" class="block text-sm font-medium text-gray-700 mb-2">Radius Absensi (m) <span class="text-red-600">*</span></label>
                <input type="number" id="radius_meters" name="radius_meters" value="{{ old('radius_meters', $officeLocation->radius_meters) }}" min="10" max="1000" required
                    class="w-full px-4 py-2 border @error('radius_meters') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('radius_meters')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="latitude" class="block text-sm font-medium text-gray-700 mb-2">Latitude <span class="text-red-600">*</span></label>
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $officeLocation->latitude) }}" placeholder="Contoh: -6.1234" required
                    class="w-full px-4 py-2 border @error('latitude') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('latitude')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="block text-sm font-medium text-gray-700 mb-2">Longitude <span class="text-red-600">*</span></label>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $officeLocation->longitude) }}" placeholder="Contoh: 106.8456" required
                    class="w-full px-4 py-2 border @error('longitude') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('longitude')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                <textarea id="address" name="address" rows="3" placeholder="Alamat lengkap"
                    class="w-full px-4 py-2 border @error('address') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', $officeLocation->address) }}</textarea>
                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-3 md:col-span-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="h-5 w-5 text-blue-600 border-gray-300 rounded" @checked(old('is_active', $officeLocation->is_active))>
                <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Update
            </button>
            <a href="{{ route('office-locations.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
