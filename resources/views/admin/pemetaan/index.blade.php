@extends('admin.layouts.app')

@section('title', 'Hasil Pemetaan Potensi')
@section('page-title', 'Hasil Pemetaan Potensi')

@section('content')
@include('admin.partials.flash')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <select name="prodi" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">Semua program studi</option>
            @foreach ($prodiList as $p)<option value="{{ $p->kodeProdi }}" @selected(request('prodi') === $p->kodeProdi)>{{ $p->namaProdi }} ({{ $p->jenjang }})</option>@endforeach
        </select>
        <input name="q" value="{{ request('q') }}" placeholder="Nama / NIM" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
        <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Filter</button>
    </form>
    <p class="text-sm text-gray-500">Mahasiswa ber-NIM yang belum mengerjakan: <b>{{ $belum }}</b></p>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
            <tr>
                <th class="px-4 py-3 text-left">Mahasiswa</th>
                @foreach ($aspek as $label)<th class="px-2 py-3 text-center">{{ \Illuminate\Support\Str::limit($label, 14, '') }}</th>@endforeach
                <th class="px-4 py-3 text-left">Rekomendasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($hasil as $h)
                <tr>
                    <td class="px-4 py-3"><p class="font-semibold">{{ $h->user->nama_lengkap }}</p><p class="text-xs text-gray-500">{{ $h->user->nim }} · {{ $h->user->pilihan_1 }}</p></td>
                    @foreach (array_keys($aspek) as $k)
                        <td class="px-2 py-3 text-center {{ ($h->skor[$k] ?? 0) >= 80 ? 'font-bold text-indigo-600' : '' }}">{{ $h->skor[$k] ?? '-' }}</td>
                    @endforeach
                    <td class="px-4 py-3 text-xs text-gray-600">
                        <b>Akademik:</b> {{ implode('; ', $h->rekomendasi['akademik'] ?? []) }}<br>
                        <b>Non-akademik:</b> {{ implode('; ', $h->rekomendasi['non_akademik'] ?? []) }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-10 text-center text-gray-400">Belum ada hasil.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $hasil->links() }}</div>
@endsection
