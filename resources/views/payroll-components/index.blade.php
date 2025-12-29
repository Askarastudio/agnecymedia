@extends('layouts.app')

@section('title', 'Manajemen Komponen Payroll')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Komponen Payroll</h2>
            @can('payroll-component.create')
            <a href="{{ route('payroll-components.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                Tambah Komponen
            </a>
            @endcan
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="p-6 bg-gray-50 border-b border-gray-200">
        <form action="{{ route('payroll-components.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama komponen..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="magnifying-glass" class="w-5 h-5 mr-2" />
                    Cari
                </button>
                <a href="{{ route('payroll-components.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="arrow-path" class="w-5 h-5 mr-2" />
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Komponen</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($payrollComponents as $component)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $component->name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($component->type === 'earning')
                            <span class="badge bg-green-100 text-green-800">
                                <x-app-icon name="plus" class="w-4 h-4 inline mr-1" />
                                Pendapatan
                            </span>
                        @else
                            <span class="badge bg-red-100 text-red-800">
                                <x-app-icon name="minus" class="w-4 h-4 inline mr-1" />
                                Potongan
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-normal">
                        <p class="text-sm text-gray-600">{{ $component->description ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center gap-2">
                            @can('payroll-component.edit')
                            <a href="{{ route('payroll-components.edit', $component) }}" class="text-blue-600 hover:text-blue-900">
                                <x-app-icon name="pencil-square" class="w-5 h-5" />
                            </a>
                            @endcan
                            @can('payroll-component.delete')
                            <form action="{{ route('payroll-components.destroy', $component) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus komponen ini?')">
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
                    <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                        <x-app-icon name="document" class="mx-auto h-12 w-12 text-gray-400 mb-2" />
                        <p>Tidak ada data komponen payroll</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($payrollComponents->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $payrollComponents->links() }}
    </div>
    @endif
</div>
@endsection
