<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PMB UMPAR') - PMB UMPAR {{ config('pmb.tahun_akademik') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: {
            brand: '#3b32c4', brand2: '#5b8def', ink: '#2f3e55', muted: '#7b879c',
            line: '#e2e6f0', panel: '#eef2fd', page: '#f6f7fb',
            ok: '#1f9d55', okbg: '#e4f5ea', warnbg: '#fff3e0', warn: '#8a4b0c', bad: '#d92d2d'
        } } } }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
        .grad { background: linear-gradient(90deg, #3b32c4 0%, #5b8def 100%); }
        [x-cloak] { display: none !important; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
    @stack('head')
</head>
<body class="bg-page text-ink min-h-screen">

<header class="grad text-white no-print">
    <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between gap-3">
        <a href="{{ auth()->check() ? route('mahasiswa.dashboard') : url('/') }}" class="flex items-center gap-3">
            <span class="w-13 h-13 rounded-full bg-white text-brand font-bold flex items-center justify-center text-sm">
                <div class="w-13 h-13 rounded-lg flex items-center justify-center">
                    <img src="/img/umpar.png" alt="" class="w-8 h-8 object-contain">
                </div>
            </span>
            <span>
                <span class="block font-bold leading-tight">PMB UMPAR</span>
                <span class="block text-xs text-white/80">Penerimaan Mahasiswa Baru {{ config('pmb.tahun_akademik') }}</span>
            </span>
        </a>

        @hasSection('header_right')
            @yield('header_right')
        @elseif(auth()->check())
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="bg-white/20 hover:bg-white/30 rounded-full px-4 py-1.5 text-sm font-semibold">
                    {{ \Illuminate\Support\Str::of(auth()->user()->nama_lengkap)->explode(' ')->first() }} ▾
                </button>
                <div x-show="open" x-cloak @click.outside="open = false" class="absolute right-0 mt-2 w-44 bg-white text-ink rounded-xl shadow-lg border border-line overflow-hidden z-30">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-3 text-sm hover:bg-page">Keluar</button>
                    </form>
                    <!-- Tombol reset password di bawah Tombol Keluar -->
                     <a href="{{ route('reset.request') }}" class="block px-4 py-3 text-sm hover:bg-page border-t border-line">Reset kata sandi</a>
                </div>
            </div>
        @endif
    </div>
</header>

<main class="max-w-4xl mx-auto px-4 py-6">
    @include('pmb.partials.flash')
    @yield('content')
</main>

<footer class="max-w-4xl mx-auto px-4 pb-8 text-xs text-muted no-print">
    Universitas Muhammadiyah Parepare &middot; Biro Kemahasiswaan, Alumni, dan Kerjasama
</footer>

@include('partials.pendaftaran-ditutup')
@stack('scripts')
</body>
</html>
