<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - PMB UMPAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { primary: {
            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa',
            500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a'
        } } } } }
    </script>
    <style>[x-cloak]{display:none!important} .animate-fade-in{animation:fadeIn .3s ease-out} @keyframes fadeIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:none}}</style>
    @stack('styles')
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 antialiased" x-data="{ sidebarOpen: false }">
<div class="flex h-screen overflow-hidden">

    {{-- Sidebar desktop --}}
    <aside class="hidden lg:flex lg:flex-col lg:w-72 bg-gradient-to-b from-gray-900 via-gray-900 to-gray-800 text-white shadow-2xl">
        <div class="flex items-center justify-center h-20 bg-gradient-to-r from-blue-600 to-blue-700 px-6 shadow-lg">
            <div class="flex items-center gap-3">
                <div class="w-13 h-13 rounded-lg flex items-center justify-center">
                    <img src="/img/umpar.png" alt="" class="w-8 h-8 object-contain">
                </div>
                <h2 class="text-xl font-bold tracking-tight">Admin Panel</h2>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">@include('admin.partials.menu')</nav>

        <div class="p-6 border-t border-gray-800/50">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="flex items-center w-full px-4 py-3 text-gray-300 hover:bg-red-500/10 hover:text-red-400 transition-all rounded-xl group">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gray-800/50 group-hover:bg-red-500/20 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                    <span class="ml-3 font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Sidebar mobile --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden"></div>
    <aside x-show="sidebarOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
           class="fixed inset-y-0 left-0 z-50 w-72 flex flex-col bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-2xl lg:hidden">
        <div class="flex items-center justify-between h-20 bg-gradient-to-r from-blue-600 to-blue-700 px-6">
            <h2 class="text-xl font-bold">Admin Panel</h2>
            <button @click="sidebarOpen = false" class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center" aria-label="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">@include('admin.partials.menu')</nav>
        <div class="p-6 border-t border-gray-800/50">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="flex items-center w-full px-4 py-3 text-gray-300 hover:text-red-400 rounded-xl"><span class="font-medium">Logout</span></button>
            </form>
        </div>
    </aside>

    {{-- Area utama --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white/80 backdrop-blur-xl shadow-sm h-20 flex items-center px-4 sm:px-6 lg:px-8 z-10 border-b border-gray-200/50">
            <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700 mr-4 w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="flex-1">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Selamat datang kembali, {{ auth()->user()->nama_lengkap }}!</p>
            </div>
            <div class="flex items-center gap-3 sm:gap-4">
                @if (! \App\Models\Pengaturan::pendaftaranDibuka() && auth()->user()->bolehAkses('admin.pengaturan.index'))
                    <a href="{{ route('admin.pengaturan.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-red-700 bg-red-50 border border-red-200 rounded-full px-3 py-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Pendaftaran ditutup
                    </a>
                @endif
                <span class="text-sm text-gray-600 hidden md:block font-medium">{{ auth()->user()->nama_lengkap }} <span class="text-xs text-gray-400">· {{ auth()->user()->role }}</span></span>
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white font-bold text-base sm:text-lg shadow-lg shadow-blue-500/30">
                    {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
