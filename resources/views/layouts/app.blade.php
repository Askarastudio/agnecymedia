<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'INSIA Media ERP') }} - @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div x-data="{ 
        sidebarOpen: window.innerWidth >= 1024,
        init() {
            this.$watch('sidebarOpen', value => {
                if (window.innerWidth >= 1024) {
                    localStorage.setItem('sidebarOpen', value);
                }
            });
        }
    }" 
    @resize.window="if (window.innerWidth >= 1024) { sidebarOpen = localStorage.getItem('sidebarOpen') !== 'false' } else { sidebarOpen = false }" 
    class="flex h-screen overflow-hidden">
        
        <!-- Sidebar Backdrop (Mobile Only) -->
        <div 
            x-show="sidebarOpen && window.innerWidth < 1024" 
            @click="sidebarOpen = false"
            class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        ></div>

        <!-- Sidebar Panel -->
        <aside 
            class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
            :class="{ '-translate-x-full': !sidebarOpen && window.innerWidth < 1024, 'translate-x-0': sidebarOpen || window.innerWidth >= 1024 }"
        >
            <!-- Logo -->
            <div class="flex items-center justify-center h-16 border-b border-gray-200">
                <span class="text-xl font-bold text-primary-600">INSIA Media ERP</span>
            </div>

            <!-- Navigation -->
            <nav class="mt-5 px-2">
                @foreach($sidebarMenus as $menu)
                    @if($menu->children->count() > 0)
                        <!-- Parent Menu with Children -->
                        <div x-data="{ open: {{ request()->routeIs($menu->code . '.*') ? 'true' : 'false' }} }" class="mb-1">
                            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-md">
                                <span class="flex items-center">
                                    <x-app-icon :name="$menu->icon ?? 'bars-3'" class="w-5 h-5 mr-3" />
                                    {{ $menu->name }}
                                </span>
                                <x-app-icon name="chevron-right" class="w-4 h-4 transition-transform" x-bind:class="open ? 'rotate-90' : ''" />
                            </button>
                            <div x-show="open" x-collapse class="ml-4 mt-1 space-y-1">
                                @foreach($menu->children as $child)
                                    <a href="{{ $child->route ? route($child->route) : '#' }}" 
                                       class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 hover:text-primary-600 rounded-md {{ request()->routeIs($child->route) ? 'bg-primary-50 text-primary-700' : '' }}">
                                        <x-app-icon :name="$child->icon ?? 'chevron-right'" class="w-4 h-4 mr-2" />
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Single Menu -->
                        <a href="{{ $menu->route ? route($menu->route) : '#' }}" 
                           class="flex items-center px-4 py-2 mb-1 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-md {{ request()->routeIs($menu->route) ? 'bg-primary-50 text-primary-700' : '' }}">
                            <x-app-icon :name="$menu->icon ?? 'rectangle-group'" class="w-5 h-5 mr-3" />
                            {{ $menu->name }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-x-hidden overflow-y-auto">
            <!-- Top Navigation -->
            <header class="bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center space-x-4">
                        <!-- Hamburger Button (Always Visible) -->
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                            <x-app-icon name="bars-3" class="w-6 h-6" />
                        </button>
                    </div>

                    <div class="flex items-center space-x-4 ml-auto">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-400 hover:text-gray-500">
                            <x-app-icon name="bell" class="w-6 h-6" />
                        </button>

                        <!-- User Menu -->
                        <div x-data="{ userMenuOpen: false }" class="relative">
                            <button @click="userMenuOpen = !userMenuOpen" class="flex items-center space-x-3 focus:outline-none">
                                <span class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>

                            <div x-show="userMenuOpen" 
                                 @click.away="userMenuOpen = false"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                            >
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Settings</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 md:p-6">
                @if(session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-error">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
