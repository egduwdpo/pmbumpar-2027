@php
use App\Models\LandingPageContent;

$hero = LandingPageContent::getSection('hero');
$stats = LandingPageContent::getSection('stats');
$features = LandingPageContent::getSection('features');
$programs = LandingPageContent::getSection('programs');
$testimonials = LandingPageContent::getSection('testimonials');
$news = LandingPageContent::getSection('news');
$footer = LandingPageContent::getSection('footer');
@endphp

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Home - Pendaftaran | UMPAR</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Archivo', 'system-ui', 'sans-serif'] },
          colors: {
            umpar: {
              50: '#f2f6fd', 100: '#e4ecfa', 200: '#c5d6f3', 300: '#9bb7e8', 400: '#5f89d4',
              500: '#2f5fbf', 600: '#5c8be8', 700: '#6f96e2', 800: '#4d76c6', 900: '#2e5ab3'
            }
          }
        }
      }
    }
  </script>
  <!-- Alpine.js -->
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <!-- Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    * { font-family: 'Archivo', system-ui, sans-serif; }
    html { scroll-behavior: smooth; }
    [x-cloak] { display: none !important; }

    /* Hero */
    .hero-overlay {
      
      background: linear-gradient(90deg, rgba(11,31,71,0.85) 0%, rgba(11,31,71,0.6) 50%, rgba(11,31,71,0.35) 100%);
    }

    /* Ombak lembut: tiga lapis, amplitudo kecil, gerak lambat */
    .wave-container { position: absolute; bottom: -1px; left: 0; right: 0; height: 120px; overflow: hidden; pointer-events: none; }
    .wave { position: absolute; bottom: 0; left: 0; width: 200%; height: 100%; background-repeat: repeat-x; background-size: 50% 100%; animation: waveMove linear infinite; }
    .wave-1 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320' preserveAspectRatio='none'%3E%3Cpath fill='%23ffffff' fill-opacity='0.22' d='M0,190 C240,140 480,140 720,190 C960,240 1200,240 1440,190 L1440,320 L0,320 Z'/%3E%3C/svg%3E"); animation-duration: 44s; }
    .wave-2 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320' preserveAspectRatio='none'%3E%3Cpath fill='%23ffffff' fill-opacity='0.4' d='M0,215 C240,185 480,185 720,215 C960,245 1200,245 1440,215 L1440,320 L0,320 Z'/%3E%3C/svg%3E"); animation-duration: 32s; animation-direction: reverse; }
    .wave-3 { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320' preserveAspectRatio='none'%3E%3Cpath fill='%23ffffff' d='M0,245 C240,228 480,228 720,245 C960,262 1200,262 1440,245 L1440,320 L0,320 Z'/%3E%3C/svg%3E"); animation-duration: 24s; }
    @keyframes waveMove { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* Muncul halus saat di-scroll */
    .reveal { opacity: 0; transform: translateY(16px); transition: opacity 0.6s ease, transform 0.6s ease; }
    .reveal.active { opacity: 1; transform: none; }
    .delay-1 { transition-delay: 0.05s; }
    .delay-2 { transition-delay: 0.1s; }
    .delay-3 { transition-delay: 0.15s; }
    .delay-4 { transition-delay: 0.2s; }
    .delay-5 { transition-delay: 0.25s; }
    .delay-6 { transition-delay: 0.3s; }

    .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease; }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 16px 32px -16px rgba(11,31,71,0.25); border-color: #c5d6f3; }

    .img-zoom { overflow: hidden; }
    .img-zoom img { transition: transform 0.6s ease; }
    .img-zoom:hover img { transform: scale(1.05); }

    ::-webkit-scrollbar { width: 10px; }
    ::-webkit-scrollbar-track { background: #f2f6fd; }
    ::-webkit-scrollbar-thumb { background: #9bb7e8; border-radius: 5px; }
    ::-webkit-scrollbar-thumb:hover { background: #5f89d4; }

    @media (prefers-reduced-motion: reduce) {
      .wave, .reveal { animation: none !important; transition: none !important; }
      .reveal { opacity: 1; transform: none; }
    }
  </style>
</head>
<body class="antialiased text-slate-800 bg-white overflow-x-hidden">

  <!-- HEADER -->
  <header class="fixed w-full z-50 transition-all duration-300"
          x-data="{ scrolled: false, mobileOpen: false }"
          x-init="scrolled = window.scrollY > 50; window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
          :class="scrolled ? 'bg-white/95 backdrop-blur shadow-sm border-b border-umpar-100' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-3">
          <div class="w-12 h-12 rounded-xl p-1 flex items-center justify-center shadow-sm">
            <img src="{{ asset('img/umpar.png') }}" alt="UMPAR" class="max-w-full max-h-full object-contain">
          </div>
          <div>
            <h1 class="text-lg font-bold leading-tight transition-colors duration-300" :class="scrolled ? 'text-umpar-900' : 'text-white'">UMPAR</h1>
            <p class="text-xs transition-colors duration-300" :class="scrolled ? 'text-slate-500' : 'text-white/80'">Universitas Muhammadiyah Parepare</p>
          </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-1">
          <a href="#program" class="px-4 py-2 rounded-lg font-medium transition-colors duration-200" :class="scrolled ? 'text-slate-700 hover:text-umpar-700 hover:bg-umpar-50' : 'text-white/90 hover:text-white hover:bg-white/10'">Program Studi</a>
          <a href="#alur" class="px-4 py-2 rounded-lg font-medium transition-colors duration-200" :class="scrolled ? 'text-slate-700 hover:text-umpar-700 hover:bg-umpar-50' : 'text-white/90 hover:text-white hover:bg-white/10'">Alur Pendaftaran</a>
          <a href="#berita" class="px-4 py-2 rounded-lg font-medium transition-colors duration-200" :class="scrolled ? 'text-slate-700 hover:text-umpar-700 hover:bg-umpar-50' : 'text-white/90 hover:text-white hover:bg-white/10'">Berita</a>
          <div class="flex items-center gap-3 ml-4">
            <a href="/login" class="px-5 py-2.5 rounded-lg font-semibold border transition-colors duration-200" :class="scrolled ? 'border-umpar-700 text-umpar-700 hover:bg-umpar-50' : 'border-white/60 text-white hover:bg-white/10'">Masuk</a>
            <a href="/register?program=ti" class="px-5 py-2.5 rounded-lg font-semibold transition-colors duration-200" :class="scrolled ? 'bg-umpar-700 text-white hover:bg-umpar-800' : 'bg-white text-umpar-800 hover:bg-umpar-50'">Daftar sekarang</a>
          </div>
        </nav>

        <!-- Mobile menu button -->
        <button @click="mobileOpen = !mobileOpen" aria-label="Menu" class="lg:hidden p-2 rounded-lg transition-colors duration-200" :class="scrolled ? 'bg-umpar-50 text-umpar-800' : 'bg-white/10 text-white'">
          <svg x-show="!mobileOpen" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg x-show="mobileOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile drawer -->
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         x-cloak
         class="lg:hidden bg-white border-t border-umpar-100 shadow-lg">
      <div class="px-6 py-6 space-y-1">
        <a href="#program" @click="mobileOpen = false" class="block py-3 px-4 rounded-lg text-slate-700 hover:bg-umpar-50 hover:text-umpar-700 font-medium">Program Studi</a>
        <a href="#alur" @click="mobileOpen = false" class="block py-3 px-4 rounded-lg text-slate-700 hover:bg-umpar-50 hover:text-umpar-700 font-medium">Alur Pendaftaran</a>
        <a href="#berita" @click="mobileOpen = false" class="block py-3 px-4 rounded-lg text-slate-700 hover:bg-umpar-50 hover:text-umpar-700 font-medium">Berita</a>
        <div class="flex gap-3 pt-4">
          <a href="{{ route('login') }}" class="flex-1 text-center py-3 rounded-lg border border-umpar-700 text-umpar-700 font-semibold hover:bg-umpar-50">Masuk</a>
          <a href="{{ route('register.form') }}" class="flex-1 text-center py-3 rounded-lg bg-umpar-700 text-white font-semibold hover:bg-umpar-800">Daftar</a>
        </div>
      </div>
    </div>
  </header>

  <main>

    <!-- HERO -->
    <section class="relative min-h-screen flex items-center overflow-hidden bg-umpar-900">
      <img src="{{ asset('img/umpar-gedung.jpg') }}" alt="Gedung Universitas Muhammadiyah Parepare" class="absolute inset-0 w-full h-full object-cover object-center">
      <div class="absolute inset-0 hero-overlay"></div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-44 z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
          <div class="text-white space-y-8">
            <div class="reveal">
              <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/25 text-sm font-medium">
                <span class="w-2 h-2 bg-white rounded-full"></span>
                {{ $hero['badge_text'] ?? 'Pendaftaran Gelombang 1 Dibuka' }}
              </span>
            </div>
            <h2 class="reveal delay-1 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.05]">
              {{ $hero['title_line1'] ?? 'Wujudkan' }}<br>
              {{ $hero['title_line2'] ?? 'Masa Depanmu' }}<br>
              {{ $hero['title_line3'] ?? 'Bersama UMPAR' }}
            </h2>
            <p class="reveal delay-2 text-lg sm:text-xl text-white/80 max-w-lg leading-relaxed">
              {{ $hero['description'] ?? 'Universitas Muhammadiyah Parepare - Kampus dengan akreditasi unggulan, nilai-nilai Islami, dan jaringan industri terluas di Sulawesi Selatan.' }}
            </p>
            <div class="reveal delay-3 flex flex-wrap gap-4">
              <a href="{{ route('register.form') }}" class="group inline-flex items-center gap-3 px-8 py-4 rounded-xl bg-white text-umpar-800 font-bold hover:bg-umpar-50 transition-colors">
                Daftar sekarang
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </a>
              <a href="#info" class="group inline-flex items-center gap-3 px-8 py-4 rounded-xl border border-white/50 text-white font-semibold hover:bg-white/10 transition-colors">
                Info lebih lanjut
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-y-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
              </a>
            </div>
            <div class="reveal delay-4 grid grid-cols-3 gap-4 pt-6 max-w-lg">
              <div class="rounded-xl bg-white/10 border border-white/20 p-4 text-center backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ $stats['stat1_value'] ?? 'A' }}</div>
                <div class="text-xs text-white/70 mt-1">{{ $stats['stat1_label'] ?? 'Akreditasi' }}</div>
              </div>
              <div class="rounded-xl bg-white/10 border border-white/20 p-4 text-center backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ $stats['stat2_value'] ?? '20+' }}</div>
                <div class="text-xs text-white/70 mt-1">{{ $stats['stat2_label'] ?? 'Prodi' }}</div>
              </div>
              <div class="rounded-xl bg-white/10 border border-white/20 p-4 text-center backdrop-blur-sm">
                <div class="text-2xl font-bold">{{ $stats['stat3_value'] ?? '5K+' }}</div>
                <div class="text-xs text-white/70 mt-1">{{ $stats['stat3_label'] ?? 'Alumni' }}</div>
              </div>
            </div>
          </div>

          <!-- Right Column - Hero Card -->
          <div class="hidden lg:block reveal delay-2">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
              <div class="img-zoom relative">
                @if(isset($hero['card_image']) && $hero['card_image'])
                  <img src="{{ Storage::url($hero['card_image']) }}" alt="Mahasiswa UMPAR" class="w-full h-72 object-cover" />
                @else
                  <img src="/img/UMPAR-3.jpg" alt="Mahasiswa UMPAR" class="w-full h-72 object-cover" />
                @endif
              </div>
              <div class="p-8">
                <div class="flex items-center gap-2 mb-4">
                  <span class="px-3 py-1 rounded-full bg-umpar-100 text-umpar-700 text-xs font-semibold">Baru</span>
                  <span class="text-sm text-slate-500">{{ $hero['card_subtitle'] ?? 'Gelombang 1 • 2025/2026' }}</span>
                </div>
                <h3 class="text-2xl font-bold text-umpar-900 mb-3">{{ $hero['card_title'] ?? 'Pendaftaran Mahasiswa Baru' }}</h3>
                <p class="text-slate-600 mb-6">{{ $hero['card_description'] ?? 'Bergabunglah dengan keluarga besar Muhammadiyah dan raih masa depan gemilang.' }}</p>
                <div class="flex gap-3">
                  <a href="{{ route('register.form') }}" class="flex-1 text-center px-6 py-3 bg-umpar-700 text-white rounded-lg font-semibold hover:bg-umpar-800 transition-colors">Daftar</a>
                  <a href="/programs" class="flex-1 text-center px-6 py-3 border border-umpar-700 text-umpar-700 rounded-lg font-semibold hover:bg-umpar-50 transition-colors">Lihat program</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="wave-container">
        <div class="wave wave-1"></div>
        <div class="wave wave-2"></div>
        <div class="wave wave-3"></div>
      </div>
    </section>

    <!-- KEUNGGULAN -->
    <section id="info" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-14">
          <h4 class="reveal text-3xl sm:text-4xl font-bold tracking-tight text-umpar-900 mb-4">
            {{ $features['section_title'] ?? 'Keunggulan' }} UMPAR
          </h4>
          <p class="reveal delay-1 text-slate-600 text-lg">
            {{ $features['section_subtitle'] ?? 'Dengan nilai-nilai Islami dan komitmen pada kualitas, kami siap mencetak generasi unggul.' }}
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="reveal delay-1 card-hover p-8 rounded-2xl bg-white border border-slate-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-umpar-700 text-white mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
              </svg>
            </div>
            <h5 class="text-xl font-bold text-umpar-900 mb-3">{{ $features['feature1_title'] ?? 'Akreditasi Unggul' }}</h5>
            <p class="text-slate-600">{{ $features['feature1_desc'] ?? 'Program studi terakreditasi BAN-PT dengan kurikulum terstandar industri.' }}</p>
          </div>

          <div class="reveal delay-2 card-hover p-8 rounded-2xl bg-white border border-slate-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-umpar-700 text-white mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h5 class="text-xl font-bold text-umpar-900 mb-3">{{ $features['feature2_title'] ?? 'Beasiswa Lengkap' }}</h5>
            <p class="text-slate-600">{{ $features['feature2_desc'] ?? 'Berbagai skema beasiswa untuk mahasiswa berprestasi dan kurang mampu.' }}</p>
          </div>

          <div class="reveal delay-3 card-hover p-8 rounded-2xl bg-white border border-slate-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-umpar-700 text-white mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
            <h5 class="text-xl font-bold text-umpar-900 mb-3">{{ $features['feature3_title'] ?? 'Nilai Islami' }}</h5>
            <p class="text-slate-600">{{ $features['feature3_desc'] ?? 'Pendidikan berbasis nilai-nilai Islam ala Muhammadiyah yang moderat.' }}</p>
          </div>

          <div class="reveal delay-4 card-hover p-8 rounded-2xl bg-white border border-slate-200">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-umpar-700 text-white mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <h5 class="text-xl font-bold text-umpar-900 mb-3">{{ $features['feature4_title'] ?? 'Siap Kerja' }}</h5>
            <p class="text-slate-600">{{ $features['feature4_desc'] ?? 'Program magang dan kerja sama industri untuk karier profesional.' }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- PROGRAM STUDI -->
    <section id="program" class="py-24 bg-umpar-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
          <h4 class="reveal text-3xl sm:text-4xl font-bold tracking-tight text-umpar-900">
            {{ $programs['section_title'] ?? 'Program Studi' }} populer
          </h4>
        </div>

        @php
            $programList = [];
            foreach($programs as $key => $value) {
                if (preg_match('/program(\d+)_title/', $key, $matches)) {
                    $index = $matches[1];
                    $programList[$index]['title'] = $value;
                } elseif (preg_match('/program(\d+)_(.+)/', $key, $matches)) {
                    $index = $matches[1];
                    $field = $matches[2];
                    $programList[$index][$field] = $value;
                }
            }
            ksort($programList);
            $totalPrograms = count($programList);
        @endphp

        <div id="program-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach($programList as $index => $program)
          <div class="reveal delay-{{ $index }} card-hover group bg-white rounded-2xl overflow-hidden border border-slate-200 {{ $index > 3 ? 'hidden program-card-hidden' : '' }}">
            <div class="img-zoom relative h-52">
              @if(isset($program['image']) && $program['image'])
                <img src="{{ Storage::url($program['image']) }}" alt="{{ $program['title'] ?? 'Program' }}" class="w-full h-full object-cover">
              @else
                <img src="/img/default-program.jpg" alt="{{ $program['title'] ?? 'Program' }}" class="w-full h-full object-cover">
              @endif
              <div class="absolute inset-0 bg-gradient-to-t from-umpar-900/70 to-transparent"></div>
              <span class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-white text-umpar-800 text-xs font-semibold">
                {{ $program['category'] ?? 'Program' }}
              </span>
            </div>
            <div class="p-6">
              <h5 class="text-xl font-bold text-umpar-900 mb-2">
                {{ $program['title'] ?? 'Program Studi' }}
              </h5>
              <p class="text-slate-600 text-sm mb-6">
                {{ $program['desc'] ?? 'Deskripsi program studi.' }}
              </p>
              <div class="flex gap-3">
                @if(isset($program['info_url']) && $program['info_url'] !== '#')
                <a href="{{ $program['info_url'] }}" target="_blank"
                   class="flex-1 text-center py-3 rounded-lg border border-umpar-700 text-umpar-700 font-semibold hover:bg-umpar-50 transition-colors">
                  Info lengkap
                </a>
                @else
                <a href="#"
                   class="flex-1 text-center py-3 rounded-lg border border-umpar-700 text-umpar-700 font-semibold hover:bg-umpar-50 transition-colors">
                  Info lengkap
                </a>
                @endif
                <a href="/register?program={{ $program['kode_prodi'] ?? '' }}"
                   class="flex-1 text-center py-3 rounded-lg bg-umpar-700 text-white font-semibold hover:bg-umpar-800 transition-colors">
                  Daftar
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>

        @if($totalPrograms > 3)
        <div class="text-center mt-12">
          <button id="toggle-programs"
                  class="inline-flex items-center gap-2 px-8 py-4 bg-umpar-700 text-white font-semibold rounded-xl hover:bg-umpar-800 transition-colors">
            <span id="toggle-text">Lihat semua program ({{ $totalPrograms }})</span>
            <svg id="toggle-icon" class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
        </div>
        @endif
      </div>

      <script>
      document.addEventListener('DOMContentLoaded', function() {
          const toggleBtn = document.getElementById('toggle-programs');
          const toggleText = document.getElementById('toggle-text');
          const toggleIcon = document.getElementById('toggle-icon');
          const hiddenCards = document.querySelectorAll('.program-card-hidden');
          let isExpanded = false;

          if (toggleBtn) {
              toggleBtn.addEventListener('click', function() {
                  isExpanded = !isExpanded;
                  hiddenCards.forEach(card => {
                      if (isExpanded) { card.classList.remove('hidden'); setTimeout(() => card.classList.add('active'), 50); }
                      else { card.classList.add('hidden'); card.classList.remove('active'); }
                  });
                  if (isExpanded) {
                      toggleText.textContent = 'Sembunyikan program';
                      toggleIcon.classList.add('rotate-180');
                  } else {
                      toggleText.textContent = 'Lihat semua program ({{ $totalPrograms }})';
                      toggleIcon.classList.remove('rotate-180');
                      document.getElementById('program').scrollIntoView({ behavior: 'smooth', block: 'start' });
                  }
              });
          }
      });
      </script>
    </section>

    <!-- ALUR PENDAFTARAN (mengikuti menu di dashboard pendaftar) -->
    @php
      $menus = [
        ['Pilih Prodi', 'Tetapkan 2 program studi pada jenjang yang sama.'],
        ['Klaim Reward', 'Pilih 1 reward dan unggah berkas pendukung.'],
        ['Bayar Registrasi Ulang', 'Lunasi tagihan, lalu NIM diterbitkan.'],
        ['Pemetaan Potensi', 'Kerjakan pemetaan, hasilnya jadi rekomendasi pengembangan.'],
      ];
    @endphp
    <section id="alur" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
          <h4 class="reveal text-3xl sm:text-4xl font-bold tracking-tight text-umpar-900 mb-4">
            {{ $testimonials['section_title'] ?? 'Alur pendaftaran' }}
          </h4>
          <p class="reveal delay-1 text-slate-600 text-lg">
            Buat akun dengan email dan nomor WhatsApp aktif, lalu aktivasi dengan kode 6 angka. Setelah masuk, selesaikan empat menu di dashboard secara berurutan.
          </p>
        </div>

        <div class="reveal grid grid-cols-1 md:grid-cols-4 gap-6">
          @foreach($menus as $i => $menu)
          <div class="relative flex md:flex-col md:items-center md:text-center gap-4 md:gap-0">
            @if(! $loop->last)
            <div class="hidden md:block absolute top-5 left-[calc(50%+1.5rem)] w-[calc(100%-1.5rem)] h-px bg-umpar-200"></div>
            @endif
            <div class="relative z-10 shrink-0 w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold md:mb-4 {{ $i === 0 ? 'bg-umpar-700 text-white' : 'bg-white text-umpar-700 border border-umpar-300' }}">{{ $i + 1 }}</div>
            <div>
              <h6 class="font-bold text-umpar-900 mb-1">Menu {{ $i + 1 }} — {{ $menu[0] }}</h6>
              <p class="text-sm text-slate-500">{{ $menu[1] }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <div class="reveal mt-10 flex items-center gap-3 text-sm text-slate-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-umpar-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          Menu berikutnya terbuka setelah menu sebelumnya tuntas.
        </div>

        <div class="reveal mt-8 rounded-2xl border border-umpar-200 bg-umpar-50 p-6 flex flex-col sm:flex-row sm:items-center gap-5">
          <div class="w-12 h-12 rounded-xl bg-umpar-700 text-white flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>
          <div class="flex-1">
            <h6 class="font-bold text-umpar-900">Baca dulu Guidebook PMB UMPAR</h6>
            <p class="text-sm text-slate-600 mt-1">Berisi profil program studi, daftar reward, dan dokumen yang perlu disiapkan. Tersedia di dashboard setelah akun aktif.</p>
          </div>
          <a href="/register?program=ti" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-umpar-700 text-white font-semibold hover:bg-umpar-800 transition-colors">
            Mulai daftar
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>
        </div>
      </div>
    </section>

    @php
      $brosurSection = \App\Models\LandingPageContent::getSection('brosur');
      $brosurImages  = isset($brosurSection['brosur_images'])
                          ? json_decode($brosurSection['brosur_images'], true)
                          : [];
      $hasBrosur     = !empty($brosurImages);
      $brosurTitle   = $brosurSection['brosur_title']       ?? 'Brosur PMB';
      $brosurDesc    = $brosurSection['brosur_description']  ?? 'Unduh brosur PMB untuk informasi lengkap pendaftaran';
      $previewLimit  = 4;
      $totalImages   = count($brosurImages);
      $hasMore       = $totalImages > $previewLimit;
    @endphp

    @if($hasBrosur)
    <section id="brosur" class="py-24 bg-umpar-800 relative overflow-hidden" x-data="brosurGallery">
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-2xl mb-12">
          <h2 class="reveal text-3xl sm:text-4xl font-bold tracking-tight text-white mb-4">{{ $brosurTitle }}</h2>
          <p class="reveal delay-1 text-white/75 text-lg">{{ $brosurDesc }}</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
          @foreach($brosurImages as $i => $imgPath)
          <div class="reveal delay-{{ min($i + 1, 4) }}"
               @if($i >= $previewLimit)
               x-show="showAll"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="opacity-0 scale-95"
               x-transition:enter-end="opacity-100 scale-100"
               @endif>

            <div class="group relative aspect-square rounded-xl overflow-hidden cursor-pointer ring-1 ring-white/20 hover:ring-white/60 transition-all duration-300"
                 @click="lightbox = '{{ Storage::url($imgPath) }}'; lightboxIndex = {{ $i }}">

              <img src="{{ Storage::url($imgPath) }}"
                   alt="{{ $brosurTitle }} – gambar {{ $i + 1 }}"
                   loading="lazy"
                   class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">

              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

              <div class="absolute bottom-3 left-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <div class="flex items-center gap-1.5 bg-white/20 backdrop-blur-sm text-white text-xs font-medium px-2.5 py-1.5 rounded-full border border-white/30">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                  </svg>
                  Lihat
                </div>
              </div>

              <a href="{{ route('brosur.download', $i) }}"
                 download
                 @click.stop
                 title="Download gambar {{ $i + 1 }}"
                 class="absolute top-2.5 right-2.5 w-8 h-8 bg-black/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-black/70 transition-colors border border-white/20 z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
              </a>
            </div>
          </div>
          @endforeach
        </div>

        @if($hasMore)
        <div class="mt-8 text-center">
          <button @click="showAll = !showAll"
                  class="inline-flex items-center gap-2 px-8 py-3 bg-white/10 text-white font-semibold rounded-full border border-white/30 hover:bg-white/20 transition-colors">
            <svg class="w-5 h-5 transition-transform duration-300" :class="showAll ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
            <span x-text="showAll ? 'Sembunyikan' : 'Tampilkan semua {{ $totalImages }} gambar'"></span>
          </button>
        </div>
        @endif
      </div>

      <!-- LIGHTBOX -->
      <div x-show="lightbox"
           x-cloak
           @click.self="lightbox = null"
           @keydown.escape.window="lightbox = null"
           @keydown.arrow-left.window="navigateLightbox(-1)"
           @keydown.arrow-right.window="navigateLightbox(1)"
           class="fixed inset-0 z-50 bg-black/95 flex items-center justify-center p-4 sm:p-8"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="opacity-0"
           x-transition:enter-end="opacity-100"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="opacity-100"
           x-transition:leave-end="opacity-0">

        <button @click="lightbox = null" aria-label="Tutup"
                class="absolute top-4 right-4 w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition-colors z-10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>

        <button @click="navigateLightbox(-1)" aria-label="Sebelumnya"
                class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition-colors z-10"
                x-show="{{ $totalImages }} > 1">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>

        <div class="relative max-w-3xl max-h-full flex flex-col items-center gap-4">
          <img :src="lightbox" class="max-w-full max-h-[80vh] object-contain rounded-xl shadow-2xl select-none">
          <div class="flex items-center gap-4">
            @if($totalImages > 1)
            <span class="text-white/70 text-sm" x-text="(lightboxIndex + 1) + ' / {{ $totalImages }}'"></span>
            @endif
            <a :href="'/brosur-pmb/download/' + lightboxIndex"
               download
               class="inline-flex items-center gap-2 px-5 py-2 bg-white/10 text-white text-sm font-medium rounded-full border border-white/30 hover:bg-white/20 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
              </svg>
              Download
            </a>
          </div>
        </div>

        <button @click="navigateLightbox(1)" aria-label="Berikutnya"
                class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition-colors z-10"
                x-show="{{ $totalImages }} > 1">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </button>
      </div>
    </section>

    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('brosurGallery', () => ({
            showAll: false,
            lightbox: null,
            lightboxIndex: 0,
            images: @json(array_values(array_map(fn($p) => Storage::url($p), $brosurImages))),
            navigateLightbox(dir) {
                const total = this.images.length;
                if (total <= 1 || this.lightbox === null) return;
                this.lightboxIndex = (this.lightboxIndex + dir + total) % total;
                this.lightbox = this.images[this.lightboxIndex];
            }
        }));
    });
    </script>
    @endif


    @php
    $newsList = [];
    foreach ($news as $key => $value) {
        if (preg_match('/^news(\d+)_title$/', $key, $matches)) {
            $newsList[(int)$matches[1]]['title'] = $value;
        } elseif (preg_match('/^news(\d+)_(.+)$/', $key, $matches)) {
            $newsList[(int)$matches[1]][$matches[2]] = $value;
        }
    }
    ksort($newsList);
    $totalNews = count($newsList);
    $initialShow = 3;
    @endphp

    <!-- BERITA -->
    <section id="berita" class="py-24 bg-umpar-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-2xl mb-12">
          <h4 class="reveal text-3xl sm:text-4xl font-bold tracking-tight text-umpar-900">
            {{ $news['section_title'] ?? 'Berita &' }} Kegiatan
          </h4>
        </div>

        @if ($totalNews > 0)

        <div id="news-container" class="grid grid-cols-1 md:grid-cols-3 gap-8">

          @foreach ($newsList as $idx => $item)
          @php
              $loopIndex = array_search($idx, array_keys($newsList));
              $isHidden  = $loopIndex >= $initialShow;
          @endphp

          <article class="reveal delay-{{ min($loopIndex + 1, 6) }} card-hover group bg-white rounded-2xl overflow-hidden border border-slate-200 {{ $isHidden ? 'news-card-hidden hidden' : '' }}">

            <div class="img-zoom relative h-52">
              @if(isset($item['image']) && $item['image'])
                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['title'] ?? 'Berita' }}" class="w-full h-full object-cover">
              @else
                <div class="w-full h-full bg-umpar-100 flex items-center justify-center text-umpar-300">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                  </svg>
                </div>
              @endif
              <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-umpar-700 text-white text-xs font-semibold">
                {{ $item['category'] ?? 'Berita' }}
              </div>
            </div>

            <div class="p-6">
              <div class="flex items-center gap-2 text-sm text-slate-500 mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $item['date'] ?? '' }}
              </div>

              <h5 class="text-lg font-bold text-umpar-900 mb-2 group-hover:text-umpar-600 transition-colors">
                {{ $item['title'] ?? 'Judul Berita' }}
              </h5>

              <p class="text-slate-600 text-sm mb-4 line-clamp-3">
                {{ $item['desc'] ?? '' }}
              </p>

              <a href="{{ route('news.show', $idx) }}" class="inline-flex items-center gap-2 text-umpar-700 font-semibold group-hover:gap-3 transition-all text-sm">
                Baca selengkapnya
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
              </a>
            </div>
          </article>
          @endforeach

        </div>

        @if ($totalNews > $initialShow)
        <div class="text-center mt-12">
          <button id="toggle-news"
                  class="inline-flex items-center gap-2 px-8 py-4 bg-umpar-700 text-white font-semibold rounded-xl hover:bg-umpar-800 transition-colors">
            <span id="toggle-news-text">Lihat semua berita ({{ $totalNews }})</span>
            <svg id="toggle-news-icon" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
        </div>
        @endif

        @else
        <div class="text-center py-16 text-slate-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
          </svg>
          <p class="text-lg font-medium">Belum ada berita yang dipublikasikan.</p>
        </div>
        @endif

      </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn  = document.getElementById('toggle-news');
        const toggleText = document.getElementById('toggle-news-text');
        const toggleIcon = document.getElementById('toggle-news-icon');
        const hiddenCards = document.querySelectorAll('.news-card-hidden');
        let isExpanded = false;

        if (!toggleBtn) return;

        toggleBtn.addEventListener('click', function () {
            isExpanded = !isExpanded;

            hiddenCards.forEach(function (card) {
                if (isExpanded) {
                    card.classList.remove('hidden');
                    setTimeout(function () { card.classList.add('active'); }, 50);
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('active');
                }
            });

            if (isExpanded) {
                toggleText.textContent = 'Sembunyikan';
                toggleIcon.classList.add('rotate-180');
            } else {
                toggleText.textContent = 'Lihat semua berita ({{ $totalNews }})';
                toggleIcon.classList.remove('rotate-180');
                document.getElementById('berita').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    </script>

    <!-- CTA -->
    <section class="py-24 bg-umpar-800 relative overflow-hidden">
      <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="reveal mx-auto mb-6 w-14 h-14 rounded-xl bg-white/10 border border-white/20 text-white flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
          </svg>
        </div>
        <h4 class="reveal delay-1 text-3xl sm:text-4xl font-bold tracking-tight text-white mb-5">
          Siap bergabung dengan keluarga Muhammadiyah?
        </h4>
        <p class="reveal delay-2 text-white/75 text-lg mb-10 max-w-2xl mx-auto">
          Jangan lewatkan kesempatan menjadi bagian dari komunitas akademik dengan nilai-nilai Islam yang moderat.
        </p>
        <div class="reveal delay-3 flex flex-wrap justify-center gap-4">
          <a href="/register?program=ti" class="inline-flex items-center gap-3 px-8 py-4 rounded-xl bg-white text-umpar-800 font-bold hover:bg-umpar-50 transition-colors">
            Daftar sekarang
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>
          <a href="#info" class="inline-flex items-center gap-3 px-8 py-4 rounded-xl border border-white/50 text-white font-semibold hover:bg-white/10 transition-colors">
            Pelajari lebih lanjut
          </a>
        </div>
      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="bg-umpar-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
        <div>
          <div class="flex items-center gap-3 mb-6">
            <div class="w-11 h-11 rounded-xl bg-white p-1 flex items-center justify-center">
              <img src="{{ asset('img/umpar.png') }}" alt="UMPAR" class="max-w-full max-h-full object-contain">
            </div>
            <div>
              <h6 class="font-bold text-lg leading-tight">UMPAR</h6>
              <p class="text-sm text-white/60">Universitas Muhammadiyah Parepare</p>
            </div>
          </div>
          <p class="text-white/60 text-sm leading-relaxed mb-6">
            {{ $footer['description'] ?? 'Kampus Muhammadiyah dengan nilai-nilai Islam moderat dan komitmen mencetak generasi unggul.' }}
          </p>
          <div class="flex gap-3">
            <a href="{{ $footer['facebook_url'] ?? '#' }}" aria-label="Facebook" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center hover:bg-white/20 transition-colors border border-white/10">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="{{ $footer['instagram_url'] ?? '#' }}" aria-label="Instagram" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center hover:bg-white/20 transition-colors border border-white/10">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="{{ $footer['youtube_url'] ?? '#' }}" aria-label="YouTube" class="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center hover:bg-white/20 transition-colors border border-white/10">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
            </a>
          </div>
        </div>

        <div>
          <h6 class="font-bold text-lg mb-6">Link cepat</h6>
          <ul class="space-y-3 text-white/60">
            <li><a href="/register?program=ti" class="hover:text-white transition-colors">Pendaftaran</a></li>
            <li><a href="/programs" class="hover:text-white transition-colors">Program studi</a></li>
            <li><a href="/news" class="hover:text-white transition-colors">Berita kampus</a></li>
            <li><a href="#alur" class="hover:text-white transition-colors">Alur pendaftaran</a></li>
          </ul>
        </div>

        <div>
          <h6 class="font-bold text-lg mb-6">Kontak</h6>
          <ul class="space-y-4 text-white/60">
            <li class="flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span>{{ $footer['address'] ?? 'Jl. Jenderal Ahmad Yani KM 6, Parepare, Sulawesi Selatan' }}</span>
            </li>
            <li class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <span>{{ $footer['phone'] ?? '(0421) 2912 2xxx' }}</span>
            </li>
            <li class="flex items-center gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              <span>{{ $footer['email'] ?? 'info@umpar.ac.id' }}</span>
            </li>
          </ul>
        </div>

        <div>
          <h6 class="font-bold text-lg mb-6">Newsletter</h6>
          <p class="text-white/60 text-sm mb-4">Dapatkan informasi terbaru seputar kampus dan pendaftaran.</p>
          <form class="flex gap-2">
            <input type="email" placeholder="Email Anda" class="flex-1 min-w-0 px-4 py-3 rounded-lg bg-white/5 border border-white/15 text-white placeholder-white/40 focus:outline-none focus:border-white/60 transition-colors">
            <button type="submit" aria-label="Kirim" class="px-4 py-3 rounded-lg bg-white text-umpar-800 hover:bg-umpar-50 transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
              </svg>
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="border-t border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-white/50 text-sm">
          © <span x-data x-text="new Date().getFullYear()">2026</span> UMPAR. All rights reserved.
        </p>
        <div class="flex items-center gap-6 text-sm text-white/50">
          <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
          <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) { entry.target.classList.add('active'); }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
          const href = this.getAttribute('href');
          if (href.length < 2) return;
          const target = document.querySelector(href);
          if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
      });
    });
  </script>

  @include('partials.pendaftaran-ditutup')
</body>
</html>