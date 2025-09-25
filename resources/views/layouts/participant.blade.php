<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div x-data="{ sidebarOpen: false }">
        
        <!-- Sidebar -->
        <aside 
            class="fixed inset-y-0 left-0 w-64 bg-white shadow-md transform -translate-x-full transition-transform duration-300 ease-in-out z-30 lg:translate-x-0"
            :class="{'translate-x-0': sidebarOpen}"
        >
             <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800">{{ config('app.name', 'Laravel') }}</h1>
            </div>
            <nav class="mt-6 flex-1 overflow-y-auto">
                <ul>
                    <li class="px-6 py-2">
                        <a href="{{ route('participant.dashboard') }}" class="block text-gray-700 hover:bg-gray-200">Dashboard</a>
                    </li>
                    <li class="px-6 py-2">
                        <a href="{{ route('participant.announcements') }}" class="block text-gray-700 hover:bg-gray-200">Pengumuman</a>
                    </li>
                    <li class="px-6 py-2">
                        <a href="{{ route('participant.profile.index') }}" class="block text-gray-700 hover:bg-gray-200">Profil</a>
                    </li>
                    <li class="px-6 py-2">
                        <a href="{{ route('participant.program') }}" class="block text-gray-700 hover:bg-gray-200">Program Pelatihan</a>
                    </li>
                    <li class="px-6 py-2">
                        <a href="{{ route('participant.certificate') }}" class="block text-gray-700 hover:bg-gray-200">Sertifikat</a>
                    </li>
                    <li class="px-6 py-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); this.closest('form').submit();"
                               class="block text-gray-700 hover:bg-gray-200">
                                {{ __('Log Out') }}
                            </a>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="lg:ml-64 transition-all duration-300 ease-in-out">
            <!-- Top bar for mobile -->
            <div class="lg:hidden flex items-center justify-start p-4 bg-white shadow-md">
                <button @click="sidebarOpen = true" class="text-gray-500 hover:text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
            
            <div class="p-10">
                @yield('content')
            </div>
        </main>
        
        <!-- Overlay for mobile -->
        <div 
            x-show="sidebarOpen" 
            @click="sidebarOpen = false" 
            class="fixed inset-0 bg-black opacity-50 z-20 lg:hidden"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-50"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-50"
            x-transition:leave-end="opacity-0"
        ></div>

    </div>
</body>
</html>
