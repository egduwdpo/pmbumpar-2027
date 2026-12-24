@extends('admin.layouts.app')
@section('title', 'Pendaftar RPL')
@section('page-title', 'Pendaftar RPL')

@section('content')
@include('admin.partials.flash')
<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
    <div class="flex gap-2">
        <a href="{{ route('admin.pendaftar.index') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm">Pendaftar PMB</a>
        <span class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Pendaftar RPL</span>
    </div>
    @if (! $bisaExport)
        <span class="text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-full px-3 py-1">Mode lihat saja</span>
    @endif
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
    <input name="q" value="{{ request('q') }}" placeholder="Nama, email, WhatsApp, NIM, no. daftar, NIK" class="rounded-lg border border-gray-200 px-3 py-2 text-sm w-72">
    <select name="jenjang" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <option value="">Semua jenjang</option>
        @foreach ($jenjangList as $j)
            <option value="{{ $j }}" @selected(request('jenjang') === $j)>{{ $j }}</option>
        @endforeach
    </select>
    <select name="prodi" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <option value="">Semua prodi</option>
        @foreach ($prodiList as $p)
            <option value="{{ $p->kodeProdi }}" @selected(request('prodi') == $p->kodeProdi)>{{ $p->namaProdi }} ({{ $p->jenjang }})</option>
        @endforeach
    </select>
    @if ($skemaList->isNotEmpty())
        <select name="skema" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">Semua skema</option>
            @foreach ($skemaList as $sk)
                <option value="{{ $sk }}" @selected(request('skema') === $sk)>{{ $sk }}</option>
            @endforeach
        </select>
    @endif
    <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Filter</button>
    <a href="{{ route('admin.pendaftar-rpl') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm">Reset</a>
    @if ($bisaExport)
        <a href="{{ route('admin.pendaftar-rpl.export', request()->query()) }}" class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm">Ekspor Excel</a>
    @endif
</form>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
            <tr>
                <th class="px-4 py-3 text-left">Pendaftar</th>
                <th class="px-4 py-3 text-left">No. HP &amp; Email</th>
                <th class="px-4 py-3 text-left">NIK &amp; TTL</th>
                <th class="px-4 py-3 text-left">Alamat</th>
                <th class="px-4 py-3 text-left">Asal Pendidikan</th>
                <th class="px-4 py-3 text-left">Prodi</th>
                <th class="px-4 py-3 text-left">NIM</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($mahasiswa as $m)
                @php $prodi = $prodiList->firstWhere('kodeProdi', $m->kode_prodi); @endphp
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $m->nama_lengkap ?? $m->nama ?? '-' }}</p>
                        <p class="text-xs text-gray-500">{{ $m->no_daftar }}</p>
                        @if (! empty($m->skema))
                            <p class="text-[11px] text-gray-400">Skema: {{ $m->skema }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600">
                        <p class="font-medium">{{ $m->no_hp ?? $m->no_whatsapp ?? '-' }}</p>
                        <p class="text-gray-500">{{ $m->email ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600">
                        <p class="font-mono">{{ $m->nik ?? '-' }}</p>
                        <p class="text-gray-400">{{ $m->tempat_lahir ?? '-' }}{{ ! empty($m->tanggal_lahir) ? ', ' . \Illuminate\Support\Carbon::parse($m->tanggal_lahir)->format('d/m/Y') : '' }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 max-w-xs">{{ $m->alamat ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs text-gray-600">
                        <p>{{ $m->asal_pendidikan ?? '-' }}</p>
                        @if (! empty($m->jenjang_asal) || ! empty($m->jurusan_asal))
                            <p class="text-gray-400">{{ $m->jenjang_asal ?? '' }} {{ $m->jurusan_asal ?? '' }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        {{ $prodi?->namaProdi ?? $m->kode_prodi }}
                        @if ($prodi?->jenjang)
                            <span class="text-xs text-gray-400">{{ $prodi->jenjang }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-mono font-semibold text-blue-700">{{ $m->nim }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $mahasiswa->onEachSide(1)->links('admin.partials.pagination') }}
@endsection
