@php
    $menunggu = \App\Models\User::terlihatOleh(auth()->user())->where('reward_status', 'menunggu_verifikasi')->count();
    $menu = [
        ['admin.dashboard',          'Dashboard',          'admin.dashboard',          'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', null],
        ['admin.pendaftar.index',    'Pendaftar',          ['admin.pendaftar.*', 'admin.pendaftar-rpl*'], 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', null],
        ['admin.reward.index',       'Verifikasi Reward',  'admin.reward.*',           'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', $menunggu],
        ['admin.pembayaran',         'Pembayaran',         'admin.pembayaran',         'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', null],
        ['admin.pemetaan.index',     'Pemetaan Potensi',   'admin.pemetaan.*',         'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', null],
        ['admin.guidebook.index',    'Guidebook',          'admin.guidebook.*',        'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', null],
        ['admin.program-studi.index','Kelola Program Studi','admin.program-studi.*',   'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222', null],
        ['admin.pengaturan.index',   'Pengaturan',         'admin.pengaturan.*',       'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z', null],
        ['admin.landing-page.index', 'Halaman Utama',      'admin.landing-page.*',     'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9', null],
        ['admin.users.index', 'Kelola Admin', 'admin.users.*', 'M12 4v16m8-8H4', null],
    ];
@endphp
@php $menu = array_filter($menu, fn ($m) => auth()->user()->bolehAkses($m[0])); @endphp
@foreach ($menu as [$rute, $label, $pola, $ikon, $lencana])
    @php $aktif = request()->routeIs($pola); @endphp

    <a href="{{ route($rute) }}"
       class="group flex items-center px-4 py-3.5 transition-all rounded-xl {{ $aktif ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-900/30' : 'text-gray-300 hover:bg-gray-800/50 hover:text-white' }}">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $aktif ? 'bg-white/20' : 'bg-gray-800/50 group-hover:bg-gray-700/60' }} transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikon }}"/></svg>
        </div>
        <span class="ml-3 font-medium flex-1">{{ $label }}</span>
        @if ($lencana)
            <span class="ml-2 text-[11px] font-bold bg-amber-500 text-white rounded-full px-2 py-0.5">{{ $lencana }}</span>
        @endif
    </a>
@endforeach

 @php $aktifReset = request()->routeIs('reset.*'); @endphp
<a href="{{ route('reset.request') }}"
   class="group flex items-center px-4 py-3.5 transition-all rounded-xl {{ $aktifReset ? 'bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg shadow-blue-900/30' : 'text-gray-300 hover:bg-gray-800/50 hover:text-white' }}">
    <div class="w-10 h-10 rounded-lg flex items-center justify-center {{ $aktifReset ? 'bg-white/20' : 'bg-gray-800/50 group-hover:bg-gray-700/60' }} transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
    </div>
    <span class="ml-3 font-medium flex-1">Reset Kata Sandi</span>
</a>
