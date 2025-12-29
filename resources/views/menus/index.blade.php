@extends('layouts.app')

@section('title', 'Manajemen Menu')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Manajemen Menu</h2>
            @can('menu.create')
            <a href="{{ route('menus.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="plus" class="w-5 h-5 mr-2" />
                Tambah Menu
            </a>
            @endcan
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="p-6 bg-gray-50 border-b border-gray-200">
        <form action="{{ route('menus.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama atau kode menu..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                    <x-app-icon name="magnifying-glass" class="w-5 h-5 mr-2" />
                    Cari
                </button>
                <a href="{{ route('menus.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Icon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($menus as $menu)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900 flex items-center">
                            @if($menu->icon)
                            <x-app-icon :name="$menu->icon" class="w-4 h-4 mr-2 text-gray-500" />
                            @endif
                            {{ $menu->name }}
                        </div>
                        @if($menu->children->count() > 0)
                        <div class="ml-6 mt-2 space-y-1">
                            @foreach($menu->children as $child)
                            <div class="text-xs text-gray-500 flex items-center py-1">
                                <span class="text-gray-300 mr-2">→</span>
                                @if($child->icon)
                                <x-app-icon :name="$child->icon" class="w-3 h-3 mr-1" />
                                @endif
                                {{ $child->name }}
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                            {{ $menu->code }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $menu->icon ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $menu->route ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($menu->is_active)
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            Aktif
                        </span>
                        @else
                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                            Nonaktif
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center gap-2">
                            @can('menu.edit')
                            <a href="{{ route('menus.edit', $menu) }}" class="text-blue-600 hover:text-blue-900">
                                <x-app-icon name="pencil-square" class="w-5 h-5" />
                            </a>
                            @endcan
                            @can('menu.delete')
                            @if(!$menu->children()->exists())
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">
                                    <x-app-icon name="trash" class="w-5 h-5" />
                                </button>
                            </form>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        <x-app-icon name="document" class="mx-auto h-12 w-12 text-gray-400 mb-2" />
                        <p>Tidak ada data menu</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($menus->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $menus->links() }}
    </div>
    @endif
</div>
@endsection
