@php
use App\Models\LandingPageContent;
use App\Models\Reward;

$hero         = LandingPageContent::getSection('hero');
$stats        = LandingPageContent::getSection('stats');
$features     = LandingPageContent::getSection('features');
$programs     = LandingPageContent::getSection('programs');
$news         = LandingPageContent::getSection('news');
$footer       = LandingPageContent::getSection('footer');
$brosurSection = LandingPageContent::getSection('brosur');

// ---- program studi
$programList = [];
foreach ($programs as $key => $value) {
    if (preg_match('/^program(\d+)_(.+)$/', $key, $m)) {
        $programList[(int) $m[1]][$m[2]] = $value;
    }
}
ksort($programList);
$totalPrograms = count($programList);
$programAwal   = 3;

// ---- berita
$newsList = [];
foreach ($news as $key => $value) {
    if (preg_match('/^news(\d+)_(.+)$/', $key, $m)) {
        $newsList[(int) $m[1]][$m[2]] = $value;
    }
}
ksort($newsList);
$totalNews   = count($newsList);
$beritaAwal  = 3;

// ---- brosur
$brosurImages = isset($brosurSection['brosur_images']) ? (json_decode($brosurSection['brosur_images'], true) ?: []) : [];
$brosurTitle  = $brosurSection['brosur_title'] ?? 'Brosur PMB';
$brosurDesc   = $brosurSection['brosur_description'] ?? 'Unduh brosur PMB untuk informasi lengkap pendaftaran.';
$brosurUrls   = array_values(array_map(fn ($p) => \Illuminate\Support\Facades\Storage::url($p), $brosurImages));

// ---- potongan reward tertinggi (dari matriks reward, bila sudah di-seed)
try { $potonganMaks = (int) Reward::where('is_active', true)->max('potongan_persen'); } catch (\Throwable $e) { $potonganMaks = 0; }

$tahunAkademik = config('pmb.tahun_akademik', '2027/2028');
@endphp
<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PMB {{ $tahunAkademik }} | Universitas Muhammadiyah Parepare</title>
  <meta name="description" content="Penerimaan Mahasiswa Baru {{ $tahunAkademik }} Universitas Muhammadiyah Parepare. Daftar online, klaim reward, dan dapatkan NIM.">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {
        fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
        colors: {
          umpar: { 50: '#f1f5fc', 100: '#e1e9f8', 200: '#c3d3f1', 500: '#2f5fc4', 600: '#1f4fb0', 700: '#173f8f', 800: '#102f6e', 900: '#0b2150' },
          hijau: { 50: '#eef6f1', 100: '#d9ebe0', 600: '#2f7d5b', 700: '#256b4c' },
        },
      } },
    }
  </script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    html { scroll-padding-top: 5rem; }
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; -webkit-font-smoothing: antialiased; }
    [x-cloak] { display: none !important; }

    /* Perpindahan section: muncul pelan dari bawah, satu kali, tanpa efek berlebihan */
    .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; transition-delay: var(--d, 0s); }
    .reveal.is-visible { opacity: 1; transform: none; }

    .hero-img { background-image: url('{{ asset('img/hero-umpar.jpg') }}'); background-size: cover; background-position: center; }
    .hero-shade { background: linear-gradient(100deg, rgba(8,24,64,.92) 0%, rgba(11,33,80,.74) 42%, rgba(11,33,80,.22) 100%); }
    @media (max-width: 1023px) { .hero-shade { background: linear-gradient(180deg, rgba(8,24,64,.88) 0%, rgba(11,33,80,.78) 100%); } }
    .hero-fade { background: linear-gradient(to bottom, rgba(255,255,255,0), #fff); }

    .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: .75rem; font-weight: 600; padding: .8rem 1.5rem; transition: background-color .25s ease, color .25s ease, border-color .25s ease, box-shadow .25s ease; }
    .btn-primary { background: #1f4fb0; color: #fff; }
    .btn-primary:hover { background: #173f8f; box-shadow: 0 8px 20px -8px rgba(23,63,143,.6); }
    .btn-light { background: #fff; color: #0b2150; }
    .btn-light:hover { background: #e1e9f8; }
    .btn-ghost { border: 1.5px solid rgba(255,255,255,.55); color: #fff; }
    .btn-ghost:hover { background: rgba(255,255,255,.12); }
    .btn-outline { border: 1.5px solid #c3d3f1; color: #173f8f; background: #fff; }
    .btn-outline:hover { border-color: #1f4fb0; background: #f1f5fc; }

    .card { background: #fff; border: 1px solid #e5eaf3; border-radius: 1rem; transition: box-shadow .3s ease, transform .3s ease, border-color .3s ease; }
    .card:hover { box-shadow: 0 14px 30px -18px rgba(11,33,80,.35); transform: translateY(-3px); border-color: #c3d3f1; }
    .eyebrow { font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #2f7d5b; }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .reveal { opacity: 1; transform: none; transition: none; }
      .card:hover { transform: none; }
    }
  </style>
  <noscript><style>.reveal { opacity: 1; transform: none; }</style></noscript>
</head>

<body class="bg-white text-slate-700 antialiased">

{{-- ================================================================ HEADER --}}
<header x-data="{ scrolled: false, open: false }" x-init="scrolled = window.scrollY > 24; window.addEventListener('scroll', () => scrolled = window.scrollY > 24, { passive: true })"
        class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled || open ? 'bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm' : 'bg-transparent'">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
    <a href="#top" class="flex items-center gap-3">
      <span class="w-10 h-10 rounded-lg bg-white flex items-center justify-center overflow-hidden ring-1 ring-slate-200">
        <img src="{{ asset('img/umpar.png') }}" alt="UMPAR" class="max-w-full max-h-full object-contain">
      </span>
      <span class="leading-tight">
        <span class="block text-sm font-bold transition-colors" :class="scrolled || open ? 'text-umpar-900' : 'text-white'">UMPAR</span>
        <span class="block text-[11px] transition-colors" :class="scrolled || open ? 'text-slate-500' : 'text-white/75'">Universitas Muhammadiyah Parepare</span>
      </span>
    </a>

    <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
      @foreach ([['#program', 'Program Studi'], ['#alur', 'Alur Pendaftaran'], ['#berita', 'Berita']] as [$href, $label])
        <a href="{{ $href }}" class="px-3.5 py-2 rounded-lg transition-colors" :class="scrolled ? 'text-slate-600 hover:text-umpar-700 hover:bg-umpar-50' : 'text-white/90 hover:text-white hover:bg-white/10'">{{ $label }}</a>
      @endforeach
      @if (count($brosurUrls))
        <a href="#brosur" class="px-3.5 py-2 rounded-lg transition-colors" :class="scrolled ? 'text-slate-600 hover:text-umpar-700 hover:bg-umpar-50' : 'text-white/90 hover:text-white hover:bg-white/10'">Brosur</a>
      @endif
      <a href="{{ route('login') }}" class="ml-3 btn !py-2 !px-4 text-sm" :class="scrolled ? 'btn-outline' : 'btn-ghost'">Masuk</a>
      <a href="{{ route('register.form') }}" class="btn btn-primary !py-2 !px-4 text-sm" :class="scrolled ? '' : '!bg-white !text-umpar-900 hover:!bg-umpar-100'">Daftar</a>
    </nav>

    <button @click="open = !open" class="lg:hidden p-2 rounded-lg" :class="scrolled || open ? 'text-umpar-900 bg-slate-100' : 'text-white bg-white/10'" aria-label="Menu">
      <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>

  <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="lg:hidden bg-white border-t border-slate-200">
    <div class="px-4 py-4 space-y-1 text-slate-700 font-medium">
      @foreach ([['#program', 'Program Studi'], ['#alur', 'Alur Pendaftaran'], ['#berita', 'Berita']] as [$href, $label])
        <a href="{{ $href }}" @click="open = false" class="block px-3 py-2.5 rounded-lg hover:bg-umpar-50">{{ $label }}</a>
      @endforeach
      <div class="flex gap-3 pt-3">
        <a href="{{ route('login') }}" class="btn btn-outline flex-1">Masuk</a>
        <a href="{{ route('register.form') }}" class="btn btn-primary flex-1">Daftar</a>
      </div>
    </div>
  </div>
</header>

<main id="top">

{{-- ================================================================ HERO --}}
<section class="relative min-h-[92vh] flex items-center hero-img">
  <div class="absolute inset-0 hero-shade"></div>
  <div class="absolute inset-x-0 bottom-0 h-32 hero-fade"></div>

  <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-28">
    <div class="grid lg:grid-cols-5 gap-12 items-center">
      <div class="lg:col-span-3 text-white">
        <span class="reveal inline-flex items-center gap-2 text-sm font-medium text-white/90 border border-white/25 rounded-full px-4 py-1.5 bg-white/5">
          <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
          {{ $hero['badge_text'] ?? 'Pendaftaran ' . config('pmb.gelombang', 'Gelombang 1') . ' Dibuka' }}
        </span>

        <h1 class="reveal mt-6 text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold leading-[1.1] tracking-tight" style="--d:.08s">
          {{ $hero['title_line1'] ?? 'Wujudkan' }}
          {{ $hero['title_line2'] ?? 'Masa Depanmu' }}<br>
          <span class="text-umpar-200">{{ $hero['title_line3'] ?? 'Bersama UMPAR' }}</span>
        </h1>

        <p class="reveal mt-6 max-w-xl text-lg text-white/80 leading-relaxed" style="--d:.16s">
          {{ $hero['description'] ?? 'Universitas Muhammadiyah Parepare: kampus dengan nilai-nilai Islami, program studi terakreditasi, dan jejaring industri yang luas di Sulawesi Selatan.' }}
        </p>

        <div class="reveal mt-8 flex flex-wrap gap-3" style="--d:.24s">
          <a href="{{ route('register.form') }}" class="btn btn-light">
            Daftar Sekarang
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
          </a>
          <a href="#alur" class="btn btn-ghost">Lihat Alur Pendaftaran</a>
        </div>

        <dl class="reveal mt-12 grid grid-cols-3 max-w-md gap-6 border-t border-white/20 pt-6" style="--d:.32s">
          @foreach ([1 => ['A', 'Akreditasi'], 2 => ['20+', 'Program Studi'], 3 => ['5K+', 'Alumni']] as $n => [$v, $l])
            <div>
              <dt class="text-2xl font-bold">{{ $stats["stat{$n}_value"] ?? $v }}</dt>
              <dd class="text-xs text-white/65 mt-0.5">{{ $stats["stat{$n}_label"] ?? $l }}</dd>
            </div>
          @endforeach
        </dl>
      </div>

      {{-- Kartu info (isi dari admin: hero card_*) --}}
      <div class="hidden lg:block lg:col-span-2 reveal" style="--d:.2s">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
          @if (!empty($hero['card_image']))
            <img src="{{ Storage::url($hero['card_image']) }}" alt="Mahasiswa UMPAR" class="w-full h-44 object-cover">
          @endif
          <div class="p-7">
            <div class="flex items-center gap-2 mb-3">
              <span class="text-[11px] font-bold tracking-wider uppercase text-hijau-700 bg-hijau-50 border border-hijau-100 rounded-full px-2.5 py-0.5">Baru</span>
              <span class="text-xs text-slate-500">{{ $hero['card_subtitle'] ?? config('pmb.gelombang', 'Gelombang 1') . ' • ' . $tahunAkademik }}</span>
            </div>
            <h2 class="text-xl font-bold text-umpar-900">{{ $hero['card_title'] ?? 'Pendaftaran Mahasiswa Baru' }}</h2>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $hero['card_description'] ?? 'Bergabunglah dengan keluarga besar Muhammadiyah dan raih masa depan gemilang.' }}</p>
            <div class="mt-5 flex gap-3">
              <a href="{{ route('register.form') }}" class="btn btn-primary flex-1 !py-2.5 text-sm">Daftar</a>
              <a href="#program" class="btn btn-outline flex-1 !py-2.5 text-sm">Lihat Program</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================================================================ KEUNGGULAN --}}
<section id="info" class="py-20 sm:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl reveal">
      <p class="eyebrow">Mengapa UMPAR</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-umpar-900">{{ $features['section_title'] ?? 'Keunggulan' }} UMPAR</h2>
      <p class="mt-3 text-slate-600 text-lg">{{ $features['section_subtitle'] ?? 'Dengan nilai-nilai Islami dan komitmen pada kualitas, kami siap mencetak generasi unggul.' }}</p>
    </div>

    <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @php
        $fitur = [
          1 => ['Akreditasi Unggul', 'Program studi terakreditasi BAN-PT dengan kurikulum terstandar industri.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
          2 => ['Beasiswa & Reward', 'Berbagai reward potongan biaya untuk kader, hafiz, berprestasi, dan keluarga alumni.', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
          3 => ['Nilai Islami', 'Pendidikan berbasis nilai-nilai Islam berkemajuan ala Muhammadiyah.', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
          4 => ['Siap Kerja', 'Program magang dan kerja sama industri untuk karier profesional.', 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ];
      @endphp
      @foreach ($fitur as $n => [$judul, $isi, $ikon])
        <div class="reveal card p-7" style="--d: {{ $n * 0.07 }}s">
          <span class="w-11 h-11 rounded-xl bg-umpar-50 text-umpar-700 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $ikon }}"/></svg>
          </span>
          <h3 class="mt-5 text-lg font-bold text-umpar-900">{{ $features["feature{$n}_title"] ?? $judul }}</h3>
          <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $features["feature{$n}_desc"] ?? $isi }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================================================================ PROGRAM STUDI --}}
<section id="program" class="py-20 sm:py-24 bg-umpar-50/60">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl reveal">
      <p class="eyebrow">Program unggulan</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-umpar-900">{{ $programs['section_title'] ?? 'Program Studi' }} Populer</h2>
    </div>

    <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse ($programList as $idx => $p)
        @php $tersembunyi = $loop->index >= $programAwal; @endphp
        <article class="reveal card overflow-hidden flex flex-col {{ $tersembunyi ? 'program-ekstra hidden' : '' }}" style="--d: {{ min($loop->index, 5) * 0.06 }}s">
          <div class="relative h-44 bg-gradient-to-br from-umpar-700 to-umpar-900">
            @if (!empty($p['image']))
              <img src="{{ Storage::url($p['image']) }}" alt="{{ $p['title'] ?? 'Program' }}" loading="lazy" class="w-full h-full object-cover">
            @endif
            <span class="absolute left-4 bottom-4 text-xs font-semibold text-white bg-hijau-600 rounded-full px-3 py-1">{{ $p['category'] ?? 'Program' }}</span>
          </div>
          <div class="p-6 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-umpar-900">{{ $p['title'] ?? 'Program Studi' }}</h3>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed flex-1">{{ $p['desc'] ?? 'Deskripsi program studi.' }}</p>
            <div class="mt-5 flex gap-3">
              <a href="{{ (!empty($p['info_url']) && $p['info_url'] !== '#') ? $p['info_url'] : '#program' }}" @if(!empty($p['info_url']) && $p['info_url'] !== '#') target="_blank" rel="noopener" @endif class="btn btn-outline flex-1 !py-2.5 text-sm">Info</a>
              <a href="{{ route('register.form') }}" class="btn btn-primary flex-1 !py-2.5 text-sm">Daftar</a>
            </div>
          </div>
        </article>
      @empty
        <p class="text-slate-500 col-span-full">Daftar program studi belum diisi.</p>
      @endforelse
    </div>

    @if ($totalPrograms > $programAwal)
      <div class="mt-10 text-center">
        <button id="toggle-program" type="button" class="btn btn-outline">
          <span id="toggle-program-text">Lihat semua program ({{ $totalPrograms }})</span>
        </button>
      </div>
    @endif
  </div>
</section>

{{-- ================================================================ ALUR PENDAFTARAN --}}
<section id="alur" class="py-20 sm:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl reveal">
      <p class="eyebrow">Langkah mudah</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-umpar-900">Alur pendaftaran, semuanya online</h2>
      <p class="mt-3 text-slate-600 text-lg">Enam langkah dari membuat akun sampai membayar biaya kuliah semester 1. Menu terbuka berurutan, jadi Anda selalu tahu langkah berikutnya.</p>
    </div>

    @php
      $langkah = [
        ['Buat akun', 'Isi lima data singkat, lalu aktivasi dengan kode 6 angka yang dikirim ke WhatsApp.'],
        ['Pilih program studi', 'Tetapkan dua pilihan program studi pada jenjang yang sama (S1, S2, atau S3).'],
        ['Klaim reward', 'Pilih satu reward' . ($potonganMaks > 0 ? ' (potongan biaya hingga ' . $potonganMaks . '%)' : '') . ' dan unggah berkas. Panitia memeriksa paling lambat 1 × 24 jam.'],
        ['Registrasi ulang & NIM', 'Biaya dihitung otomatis. NIM langsung terbit setelah registrasi lunas atau dibebaskan reward.'],
        ['Pemetaan potensi', 'Bukan ujian. Hasilnya menjadi rekomendasi pengembangan akademik dan non-akademik.'],
        ['Bayar semester 1', 'Dibayar melalui SIAKAD dengan NIM Anda. Potongan reward sudah otomatis terpasang.'],
      ];
    @endphp
    <ol class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
      @foreach ($langkah as $i => [$judul, $isi])
        <li class="reveal relative pl-14" style="--d: {{ ($i % 3) * 0.08 }}s">
          <span class="absolute left-0 top-0 w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold {{ $i === 2 ? 'bg-hijau-600 text-white' : 'bg-umpar-600 text-white' }}">{{ $i + 1 }}</span>
          <h3 class="font-bold text-umpar-900">{{ $judul }}</h3>
          <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">{{ $isi }}</p>
        </li>
      @endforeach
    </ol>

    <div class="mt-12 reveal">
      <a href="{{ route('register.form') }}" class="btn btn-primary">Mulai Daftar Sekarang</a>
    </div>
  </div>
</section>

{{-- ================================================================ BROSUR --}}
@if (count($brosurUrls))
<section id="brosur" class="py-20 sm:py-24 bg-umpar-900 text-white"
         x-data="{ urls: @js($brosurUrls), showAll: false, lightbox: null, idx: 0,
                   buka(i) { this.idx = i; this.lightbox = this.urls[i]; },
                   geser(d) { const n = this.urls.length; this.idx = (this.idx + d + n) % n; this.lightbox = this.urls[this.idx]; } }">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl reveal">
      <p class="text-xs font-bold tracking-[.12em] uppercase text-emerald-300">Brosur PMB</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-bold">{{ $brosurTitle }}</h2>
      <p class="mt-3 text-white/70 text-lg">{{ $brosurDesc }}</p>
    </div>

    <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      @foreach ($brosurUrls as $i => $url)
        <div class="reveal relative group" style="--d: {{ min($i, 4) * 0.05 }}s" @if($i >= 4) x-show="showAll" x-cloak @endif>
          <button type="button" @click="buka({{ $i }})" class="block w-full aspect-square rounded-xl overflow-hidden ring-1 ring-white/15 hover:ring-white/50 transition">
            <img src="{{ $url }}" alt="{{ $brosurTitle }} {{ $i + 1 }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
          </button>
          <a href="{{ route('brosur.download', $i) }}" download title="Unduh" class="absolute top-2 right-2 w-8 h-8 rounded-full bg-black/45 hover:bg-black/70 text-white flex items-center justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          </a>
        </div>
      @endforeach
    </div>

    @if (count($brosurUrls) > 4)
      <div class="mt-8 text-center">
        <button type="button" @click="showAll = !showAll" class="btn btn-ghost" x-text="showAll ? 'Sembunyikan' : 'Tampilkan semua {{ count($brosurUrls) }} gambar'"></button>
      </div>
    @endif
  </div>

  {{-- Lightbox --}}
  <div x-show="lightbox" x-cloak x-transition.opacity @click.self="lightbox = null" @keydown.escape.window="lightbox = null"
       @keydown.arrow-left.window="lightbox && geser(-1)" @keydown.arrow-right.window="lightbox && geser(1)"
       class="fixed inset-0 z-[60] bg-black/90 flex items-center justify-center p-4">
    <button @click="lightbox = null" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-2xl leading-none" aria-label="Tutup">×</button>
    <button x-show="urls.length > 1" @click="geser(-1)" class="absolute left-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20" aria-label="Sebelumnya">‹</button>
    <div class="flex flex-col items-center gap-4 max-w-3xl">
      <img :src="lightbox" class="max-h-[78vh] max-w-full object-contain rounded-xl">
      <div class="flex items-center gap-4 text-sm text-white/70">
        <span x-text="(idx + 1) + ' / ' + urls.length"></span>
        <a :href="'{{ url('/brosur-pmb/download') }}/' + idx" download class="btn btn-ghost !py-1.5 !px-4 text-sm">Unduh</a>
      </div>
    </div>
    <button x-show="urls.length > 1" @click="geser(1)" class="absolute right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20" aria-label="Berikutnya">›</button>
  </div>
</section>
@endif

{{-- ================================================================ BERITA --}}
<section id="berita" class="py-20 sm:py-24 {{ count($brosurUrls) ? 'bg-white' : 'bg-umpar-50/60' }}">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl reveal">
      <p class="eyebrow">Berita terbaru</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-bold text-umpar-900">{{ $news['section_title'] ?? 'Berita & Kegiatan' }}</h2>
    </div>

    @if ($totalNews > 0)
      <div class="mt-12 grid md:grid-cols-3 gap-6">
        @foreach ($newsList as $idx => $item)
          @php $tersembunyi = $loop->index >= $beritaAwal; @endphp
          <article class="reveal card overflow-hidden flex flex-col {{ $tersembunyi ? 'berita-ekstra hidden' : '' }}" style="--d: {{ min($loop->index, 5) * 0.06 }}s">
            <div class="relative h-44 bg-umpar-100">
              @if (!empty($item['image']))
                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['title'] ?? 'Berita' }}" loading="lazy" class="w-full h-full object-cover">
              @else
                <div class="w-full h-full flex items-center justify-center text-umpar-200">
                  <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
              @endif
              <span class="absolute left-4 top-4 text-xs font-semibold text-white bg-umpar-700 rounded-full px-3 py-1">{{ $item['category'] ?? 'Berita' }}</span>
            </div>
            <div class="p-6 flex-1 flex flex-col">
              <p class="text-xs text-slate-500">{{ $item['date'] ?? '' }}</p>
              <h3 class="mt-2 text-lg font-bold text-umpar-900 leading-snug">{{ $item['title'] ?? 'Judul Berita' }}</h3>
              <p class="mt-2 text-sm text-slate-600 line-clamp-3 flex-1">{{ $item['desc'] ?? '' }}</p>
              <a href="{{ route('news.show', $idx) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-umpar-700 hover:text-hijau-700 transition-colors">
                Baca selengkapnya <span aria-hidden="true">→</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      @if ($totalNews > $beritaAwal)
        <div class="mt-10 text-center">
          <button id="toggle-berita" type="button" class="btn btn-outline"><span id="toggle-berita-text">Lihat semua berita ({{ $totalNews }})</span></button>
        </div>
      @endif
    @else
      <p class="mt-10 text-slate-500">Belum ada berita yang dipublikasikan.</p>
    @endif
  </div>
</section>

{{-- ================================================================ CTA --}}
<section class="py-20 bg-umpar-800 text-white">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
    <h2 class="text-3xl sm:text-4xl font-bold">Siap bergabung dengan keluarga besar UMPAR?</h2>
    <p class="mt-4 text-white/75 text-lg">Buat akun hari ini, pilih program studi, dan klaim reward yang paling sesuai untuk Anda.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="{{ route('register.form') }}" class="btn btn-light">Daftar Sekarang</a>
      <a href="{{ route('login') }}" class="btn btn-ghost">Sudah punya akun? Masuk</a>
    </div>
  </div>
</section>
</main>

{{-- ================================================================ FOOTER --}}
<footer class="bg-umpar-900 text-white/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid gap-10 md:grid-cols-3">
    <div>
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-lg bg-white flex items-center justify-center overflow-hidden"><img src="{{ asset('img/umpar.png') }}" alt="" class="max-w-full max-h-full object-contain"></span>
        <div class="leading-tight"><p class="font-bold text-white">UMPAR</p><p class="text-xs text-white/60">Universitas Muhammadiyah Parepare</p></div>
      </div>
      <p class="mt-5 text-sm leading-relaxed text-white/65">{{ $footer['description'] ?? 'Kampus Muhammadiyah dengan nilai-nilai Islam berkemajuan dan komitmen mencetak generasi unggul.' }}</p>
      <div class="mt-5 flex gap-2">
        @foreach (['facebook_url' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
                   'instagram_url' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z',
                   'youtube_url' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'] as $kunci => $path)
          @if (!empty($footer[$kunci]) && $footer[$kunci] !== '#')
            <a href="{{ $footer[$kunci] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
            </a>
          @endif
        @endforeach
      </div>
    </div>

    <div>
      <h3 class="font-bold text-white">Tautan cepat</h3>
      <ul class="mt-4 space-y-2.5 text-sm">
        <li><a href="{{ route('register.form') }}" class="hover:text-white transition-colors">Pendaftaran</a></li>
        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk</a></li>
        <li><a href="#program" class="hover:text-white transition-colors">Program studi</a></li>
        <li><a href="#alur" class="hover:text-white transition-colors">Alur pendaftaran</a></li>
        <li><a href="#berita" class="hover:text-white transition-colors">Berita kampus</a></li>
      </ul>
    </div>

    <div>
      <h3 class="font-bold text-white">Kontak</h3>
      <ul class="mt-4 space-y-3 text-sm">
        <li>{{ $footer['address'] ?? 'Jl. Jenderal Ahmad Yani KM 6, Parepare, Sulawesi Selatan' }}</li>
        <li>{{ $footer['phone'] ?? '(0421) 2912 2xxx' }}</li>
        <li>{{ $footer['email'] ?? 'info@umpar.ac.id' }}</li>
      </ul>
    </div>
  </div>
  <div class="border-t border-white/10">
    <p class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-xs text-white/50">© {{ date('Y') }} Universitas Muhammadiyah Parepare. Hak cipta dilindungi.</p>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Muncul pelan saat di-scroll (sekali saja)
  var els = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    els.forEach(function (el) { io.observe(el); });
  } else { els.forEach(function (el) { el.classList.add('is-visible'); }); }

  // Tombol "lihat semua" (program & berita)
  function toggleDaftar(tombol, teks, kelas, labelBuka, labelTutup, sectionId) {
    var btn = document.getElementById(tombol), label = document.getElementById(teks);
    if (!btn) return;
    var kartu = document.querySelectorAll('.' + kelas), terbuka = false;
    btn.addEventListener('click', function () {
      terbuka = !terbuka;
      kartu.forEach(function (k) {
        k.classList.toggle('hidden', !terbuka);
        if (terbuka) { requestAnimationFrame(function () { k.classList.add('is-visible'); }); }
      });
      label.textContent = terbuka ? labelTutup : labelBuka;
      if (!terbuka) document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }
  toggleDaftar('toggle-program', 'toggle-program-text', 'program-ekstra', 'Lihat semua program ({{ $totalPrograms }})', 'Sembunyikan', 'program');
  toggleDaftar('toggle-berita', 'toggle-berita-text', 'berita-ekstra', 'Lihat semua berita ({{ $totalNews }})', 'Sembunyikan', 'berita');
});
</script>
@include('partials.pendaftaran-ditutup')
</body>
</html>
