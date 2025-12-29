@extends('layouts.app')

@section('title', 'Manajemen Perusahaan')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Perusahaan</h2>
            @can('company.create')
            <a href="{{ route('companies.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                Tambah Perusahaan
            </a>
            @endcan
        </div>
    </div>

    <div class="p-6 bg-gray-50 border-b border-gray-200">
        <form action="{{ route('companies.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau kode perusahaan"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="is_active" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua</option>
                    <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                    <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="magnifying-glass" class="w-5 h-5 mr-2" />
                    Cari
                </button>
                <a href="{{ route('companies.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Perusahaan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Karyawan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($companies as $company)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $company->name }}</div>
                        <p class="text-sm text-gray-500">{{ $company->address ?: '-' }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $company->code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $company->phone ?: '-' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $company->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $company->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('office-locations.index', ['company_id' => $company->id]) }}" class="text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center gap-1">
                            <x-app-icon name="map-pin" class="w-4 h-4" />
                            <span>{{ $company->office_locations_count ?? $company->officeLocations_count ?? 0 }} Lokasi</span>
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $company->employees_count ?? 0 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center gap-2">
                            @can('attendance.view')
                            <a href="{{ route('office-locations.index', ['company_id' => $company->id]) }}" 
                               class="text-green-600 hover:text-green-900" 
                               title="Lokasi Kantor">
                                <x-app-icon name="map-pin" class="w-5 h-5" />
                            </a>
                            @endcan
                            @can('company.edit')
                            <a href="{{ route('companies.edit', $company) }}" class="text-blue-600 hover:text-blue-900">
                                <x-app-icon name="pencil-square" class="w-5 h-5" />
                            </a>
                            @endcan
                            @can('company.delete')
                            <form action="{{ route('companies.destroy', $company) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus perusahaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <x-app-icon name="trash" class="w-5 h-5" />
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                        <x-app-icon name="document" class="mx-auto h-12 w-12 text-gray-400 mb-2" />
                        <p>Tidak ada data perusahaan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($companies->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $companies->links() }}
    </div>
    @endif
</div>
@endsection
