@php
    $u = auth()->user();
    $langkah = [
        1 => ['Pilih Prodi', $u->menu1Selesai()],
        2 => ['Klaim Reward', $u->menu2Selesai()],
        3 => ['Registrasi Ulang', $u->menu3Selesai()],
        4 => ['Pemetaan Potensi', $u->menu4Selesai()],
    ];
@endphp
<div class="flex items-start justify-between mb-6 no-print">
    @foreach ($langkah as $n => [$label, $selesai])
        <div class="flex-1 flex flex-col items-center relative">
            @if ($n > 1)
                <span class="absolute top-4 right-1/2 w-full h-0.5 {{ $langkah[$n - 1][1] ? 'bg-ok' : 'bg-line' }}"></span>
            @endif
            <span class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2
                {{ $selesai ? 'bg-ok border-ok text-white' : ($n === $aktif ? 'bg-brand border-brand text-white' : 'bg-white border-line text-muted') }}">
                {{ $selesai ? '✓' : $n }}
            </span>
            <span class="mt-1 text-[11px] text-center {{ $n === $aktif ? 'font-bold text-ink' : 'text-muted' }}">{{ $label }}</span>
        </div>
    @endforeach
</div>
