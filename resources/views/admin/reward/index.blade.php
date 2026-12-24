@extends('admin.layouts.app')

@section('title', 'Verifikasi Reward')
@section('page-title', 'Verifikasi Reward')

@section('content')
@include('admin.partials.flash')
@php
    $tabs = ['menunggu_verifikasi' => 'Menunggu', 'tidak_terverifikasi' => 'Perlu perbaikan', 'terverifikasi' => 'Terverifikasi'];
@endphp


<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex gap-2">
        @foreach ($tabs as $k => $label)
            <a href="{{ route('admin.reward.index', ['tab' => $k]) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold border {{ $tab === $k ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-600 border-gray-200' }}">
                {{ $label }} <span class="ml-1 opacity-80">({{ $hitung[$k] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
    <form method="GET" class="flex gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama / no. registrasi" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Cari</button>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
            <tr>
                <th class="px-4 py-3 text-left">Antrean</th><th class="px-4 py-3 text-left">Pendaftar</th>
                <th class="px-4 py-3 text-left">Reward</th><th class="px-4 py-3 text-left">Dikirim</th>
                <th class="px-4 py-3 text-left">Batas 1×24 jam</th><th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($users as $i => $u)
                @php $batas = $u->reward_dikirim_at?->copy()->addHours(config('pmb.verifikasi_jam')); @endphp
                <tr>
                    <td class="px-4 py-3 font-bold">{{ $users->firstItem() + $i }}</td>
                    <td class="px-4 py-3"><p class="font-semibold">{{ $u->nama_lengkap }}</p><p class="text-xs text-gray-500">{{ $u->nomor_registrasi }} · {{ $u->jenjang }} · {{ $u->pilihan_1 }}</p></td>
                    <td class="px-4 py-3">{{ $u->reward->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs">{{ $u->reward_dikirim_at?->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 text-xs {{ $tab === 'menunggu_verifikasi' && $batas && $batas->isPast() ? 'text-red-600 font-bold' : '' }}">
                        {{ $tab === 'menunggu_verifikasi' ? $batas?->format('d M Y H:i') : $u->reward_diverifikasi_at?->format('d M Y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('admin.reward.show', $u) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold">{{ $tab === 'menunggu_verifikasi' ? 'Periksa' : 'Lihat' }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $users->onEachSide(1)->links('admin.partials.pagination') }}
@endsection
