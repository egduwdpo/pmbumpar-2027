@extends('admin.layouts.app')
@section('title', 'Pendaftar')
@section('page-title', 'Pendaftar')

@section('content')
@include('admin.partials.flash')
<div class="flex gap-2 mb-4">
    <span class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Pendaftar PMB</span>
    <a href="{{ route('admin.pendaftar-rpl') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm">Pendaftar RPL</a>
</div>
<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
    <input name="q" value="{{ request('q') }}" placeholder="Nama, email, WhatsApp, NIM, no. registrasi" class="rounded-lg border border-gray-200 px-3 py-2 text-sm w-72">
    <select name="jenjang" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <option value="">Semua jenjang</option>
        @foreach (config('pmb.jenjang') as $j)<option value="{{ $j }}" @selected(request('jenjang') === $j)>{{ $j }}</option>@endforeach
    </select>
    <select name="prodi" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <option value="">Semua prodi</option>
        @foreach ($prodiList as $p)<option value="{{ $p->kodeProdi }}" @selected(request('prodi') === $p->kodeProdi)>{{ $p->namaProdi }} ({{ $p->jenjang }})</option>@endforeach
    </select>
    <select name="tahap" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <option value="">Semua tahap</option>
        @foreach ($tahapList as $k => $label)<option value="{{ $k }}" @selected(request('tahap') === $k)>{{ $label }}</option>@endforeach
    </select>
    <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Filter</button>
    <a href="{{ route('admin.pendaftar.export', request()->query()) }}" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm">Ekspor CSV</a>
</form>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
            <tr><th class="px-4 py-3 text-left">Pendaftar</th><th class="px-4 py-3 text-left">No. HP &amp; Email</th><th class="px-4 py-3 text-left">Prodi</th><th class="px-4 py-3 text-left">Reward</th><th class="px-4 py-3 text-left">Tahap</th><th class="px-4 py-3 text-left">NIM</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($users as $u)
                <tr>
                    <td class="px-4 py-3"><p class="font-semibold">{{ $u->nama_lengkap }}</p><p class="text-xs text-gray-500">{{ $u->nomor_registrasi }}</p></td>
                    <td class="px-4 py-3 text-xs text-gray-600"><p class="font-medium">{{ $u->no_whatsapp ?: '-' }}</p><p class="text-gray-500">{{ $u->email ?: '-' }}</p></td>
                    <td class="px-4 py-3">{{ $u->programStudiPilihan1?->namaProdi ?? '-' }} <span class="text-xs text-gray-400">{{ $u->jenjang }}</span></td>
                    <td class="px-4 py-3">{{ $u->reward?->nama ?? '-' }}</td>
                    <td class="px-4 py-3"><span class="text-xs rounded-full px-2.5 py-1 bg-gray-100">{{ $u->tahap() }}</span></td>
                    <td class="px-4 py-3 font-mono">{{ $u->nim ?? '-' }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.pendaftar.show', $u->id) }}" class="text-primary-600 font-semibold">Detail</a>
                            @if (auth()->user()->bolehHapusPendaftar())
                                <form method="POST" action="{{ route('admin.pendaftar.destroy', $u->id) }}" data-confirm="Hapus pendaftar {{ $u->nama_lengkap }}{{ $u->nim ? ' (NIM ' . $u->nim . ')' : '' }}? Semua data, berkas, pembayaran, dan hasil pemetaan pendaftar ini akan ikut terhapus." onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 font-semibold hover:text-red-700">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $users->onEachSide(1)->links('admin.partials.pagination') }}
@endsection
