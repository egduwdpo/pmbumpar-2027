@extends('layouts.pmb')
@section('title', 'Klaim Reward')

@php use App\Services\TagihanService as T; @endphp

@section('content')
@include('pmb.partials.stepper', ['aktif' => 2])

@if ($pengingat)
{{-- Pengingat Menu 2 (SOP I.3): hanya bagi yang belum pernah membuka guidebook --}}
<div class="mb-4 rounded-xl bg-panel border border-brand/20 text-brand text-sm px-4 py-3 flex items-center justify-between gap-3">
    <span><b>Belum membaca guidebook?</b> Daftar dokumen untuk setiap reward ada di sana. Membacanya sebentar lebih cepat daripada mengulang unggahan berkas.</span>
    <a href="{{ route('guidebook.show', ['dari' => 'pengingat']) }}" class="shrink-0 font-bold underline">Buka guidebook</a>
</div>
@endif

<div class="bg-white rounded-2xl border border-line p-6"
     x-data="{ sel: @js(old('reward_id', $user->reward_id)), cari: '' }">
    <h1 class="text-lg font-bold">Menu 2 — Klaim Reward</h1>
    <p class="text-xs text-muted">Daftar reward jenjang {{ $user->jenjang }}. Setiap kartu memuat sasaran, dokumen yang dibutuhkan, dan apresiasinya.</p>

    <div class="mt-4 rounded-xl bg-warnbg border border-amber-200 text-warn text-sm px-4 py-3">Reward tidak dapat ditumpuk. Pilih satu yang paling sesuai dengan keadaan Anda.</div>

    <input type="text" x-model="cari" placeholder="Cari reward..." class="mt-4 w-full rounded-lg border border-line px-3 py-2 text-sm focus:outline-none focus:border-brand">

    <form method="POST" action="{{ route('reward.klaim') }}" class="mt-4">
        @csrf
        <div class="space-y-3">
            @foreach ($rewards as $i => $r)
                @php $m = $r['model']; @endphp
                <label class="block rounded-2xl border cursor-pointer p-4"
                       x-show="!cari || @js(mb_strtolower($m->nama . ' ' . $m->sasaran)).includes(cari.toLowerCase())"
                       :class="sel == {{ $m->id }} ? 'border-2 border-brand bg-panel' : 'border-line hover:bg-page'">
                    <div class="flex items-start gap-3">
                        <input type="radio" name="reward_id" value="{{ $m->id }}" x-model="sel" class="mt-1 accent-brand">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-bold">{{ $m->nama }}</span>
                                <span class="text-xs font-bold {{ $r['nilai'] > 0 ? 'text-ok' : 'text-muted' }}">
                                    @if ($r['nilai'] > 0) Nilai manfaat {{ T::rupiah($r['nilai']) }} @elseif ($m->manual_approval) Ditentukan panitia @else Tanpa potongan @endif
                                </span>
                            </div>
                            <p class="text-xs text-muted mt-0.5">{{ $m->sasaran }}</p>

                            <div class="flex flex-wrap gap-2 mt-2" x-show="sel != {{ $m->id }}">
                                @foreach ($m->apresiasiLabels() as $a)
                                    <span class="text-[11px] font-semibold bg-okbg text-ok rounded-md px-2 py-0.5">{{ $a }}</span>
                                @endforeach
                            </div>

                            <div x-show="sel == {{ $m->id }}" x-cloak class="mt-3 pt-3 border-t border-line">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-[11px] font-bold text-muted uppercase">Dokumen yang dibutuhkan</p>
                                        <ul class="mt-1 space-y-1 text-sm">
                                            @foreach ($r['dokumen'] as $d)
                                                <li class="flex gap-2"><span class="{{ $d['kategori'] === 'reward' ? 'text-amber-600' : 'text-brand' }}">●</span>{{ $d['label'] }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-bold text-muted uppercase">Apresiasi yang diperoleh</p>
                                        <div class="flex flex-col items-start gap-1.5 mt-1">
                                            @foreach ($m->apresiasiLabels() as $a)
                                                <span class="text-xs font-semibold bg-okbg text-ok rounded-md px-2.5 py-1">{{ $a }}</span>
                                            @endforeach
                                        </div>
                                        @if ($m->bintang)<p class="text-[11px] text-muted mt-1">* ketentuan rinci ditetapkan panitia.</p>@endif
                                    </div>
                                </div>
                                <div class="mt-3 rounded-lg border-2 border-brand bg-white px-3 py-2 flex flex-wrap items-center justify-between gap-2 text-sm">
                                    <span class="font-bold text-brand">
                                        @if ($r['nilai'] > 0) Nilai manfaat untuk {{ $prodi }}: {{ T::rupiah($r['nilai']) }} pada semester pertama @else Manfaat ditetapkan panitia saat verifikasi @endif
                                    </span>
                                    <span class="text-[11px] font-bold rounded px-2 py-1 {{ $r['siap'] === $r['total'] ? 'bg-okbg text-ok' : 'bg-page text-muted' }}">
                                        {{ $r['siap'] === $r['total'] ? 'Berkas Anda: siap' : 'Berkas diunggah: ' . $r['siap'] . ' dari ' . $r['total'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="flex items-center justify-between gap-3 mt-6">
            <a href="{{ route('mahasiswa.dashboard') }}" class="border-2 border-line text-muted font-bold rounded-xl px-6 py-3 text-sm">KEMBALI</a>
            <button class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90 disabled:opacity-40" :disabled="!sel">KLAIM REWARD INI</button>
        </div>
    </form>
</div>
@endsection
