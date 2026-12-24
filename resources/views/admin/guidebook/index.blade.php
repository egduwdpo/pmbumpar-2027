@extends('admin.layouts.app')
@section('title', 'Guidebook')
@section('page-title', 'Guidebook PMB')

@section('content')
@include('admin.partials.flash')

@php
    $target = 70;
    $pm = $stat['persen_menu1'];
@endphp

{{-- Status tayang --}}
@if ($aktifTersedia)
    <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 text-green-800 px-5 py-4 text-sm flex flex-wrap items-center justify-between gap-3">
        <span><b>Guidebook tayang:</b> {{ $aktifTersedia->judul }} ({{ strtoupper($aktifTersedia->ekstensi) }}, {{ $aktifTersedia->ukuranBaca() }}). Panel, pop-up, dan pengingat Menu 2 tampil bagi pendaftar.</span>
        <a href="{{ route('admin.guidebook.berkas', $aktifTersedia) }}" target="_blank" class="font-bold underline">Pratinjau</a>
    </div>
@else
    <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 text-amber-800 px-5 py-4 text-sm">
        <b>Belum ada guidebook aktif.</b> Panel, pop-up, dan pengingat guidebook <u>tidak</u> ditayangkan kepada pendaftar sampai berkas diunggah dan diaktifkan
        (SOP Catatan 6: terbitkan guidebook sebelum sistem dibuka).
    </div>
@endif

{{-- Kartu pemantauan --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-xs text-gray-500">Pendaftar yang sudah membuka guidebook</p>
        <p class="text-3xl font-extrabold mt-1">{{ $stat['membuka'] }}<span class="text-base font-semibold text-gray-400"> / {{ $stat['total'] }}</span></p>
        <p class="text-xs text-gray-500 mt-1">{{ $stat['persen'] }}% dari akun aktif</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-xs text-gray-500">Membuka sebelum Menu 1 <span class="text-gray-400">(target {{ $target }}%)</span></p>
        <p class="text-3xl font-extrabold mt-1 {{ $pm === null ? 'text-gray-400' : ($pm >= $target ? 'text-green-600' : 'text-red-600') }}">{{ $pm === null ? '-' : $pm . '%' }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $stat['sebelum_menu1'] }} dari {{ $stat['menu1'] }} pendaftar yang membuka Menu 1</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-xs text-gray-500">Pop-up pertama kali</p>
        <p class="text-3xl font-extrabold mt-1">{{ $stat['popup'] }}</p>
        <p class="text-xs text-gray-500 mt-1">"Baca Sekarang": {{ $stat['baca_sekarang'] }} · "Nanti saja": {{ $stat['nanti_saja'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-xs text-gray-500">Versi tersimpan</p>
        <p class="text-3xl font-extrabold mt-1">{{ $versi->count() }}</p>
        <p class="text-xs text-gray-500 mt-1">hanya satu yang aktif</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Unggah --}}
    <form method="POST" action="{{ route('admin.guidebook.store') }}" enctype="multipart/form-data" class="lg:col-span-1 bg-white rounded-2xl shadow-lg border border-gray-100 p-6 h-fit">
        @csrf
        <h3 class="font-bold text-lg text-gray-900">Unggah Guidebook</h3>
        <p class="text-xs text-gray-500 mt-1 mb-4">Format PDF (disarankan, tampil langsung di peramban), Word, PowerPoint, Excel, atau ODT. Maksimal 30 MB.</p>

        <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', 'Guidebook PMB UMPAR 2027') }}" required maxlength="150"
               class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">

        <label class="block text-sm font-medium text-gray-700 mt-4 mb-1">Berkas</label>
        <input type="file" name="berkas" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.odt"
               class="w-full text-sm border-2 border-dashed border-gray-300 rounded-xl p-3 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:px-4 file:py-2 file:font-semibold">

        <label class="flex items-center gap-2 mt-4 text-sm text-gray-700">
            <input type="checkbox" name="aktifkan" value="1" checked class="rounded border-gray-300 text-blue-600">
            Jadikan guidebook aktif (menggantikan yang sekarang)
        </label>

        <button class="mt-5 w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl py-3 shadow-lg shadow-blue-500/30">Unggah</button>
    </form>

    {{-- Daftar versi --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100"><h3 class="font-bold text-lg text-gray-900">Versi Guidebook</h3></div>
        <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr><th class="px-5 py-3 text-left">Guidebook</th><th class="px-5 py-3 text-left">Diunggah</th><th class="px-5 py-3 text-center">Dibuka</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($versi as $g)
                    <tr>
                        <td class="px-5 py-3"><p class="font-semibold">{{ $g->judul }}</p><p class="text-xs text-gray-500">{{ $g->nama_asli }} · {{ strtoupper($g->ekstensi) }} · {{ $g->ukuranBaca() }}</p></td>
                        <td class="px-5 py-3 text-xs text-gray-600">{{ $g->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3 text-center font-bold">{{ $g->dibuka }}</td>
                        <td class="px-5 py-3">
                            @if ($g->is_active)<span class="text-xs font-bold bg-green-100 text-green-700 rounded-full px-3 py-1">AKTIF</span>
                            @else<span class="text-xs bg-gray-100 text-gray-500 rounded-full px-3 py-1">Arsip</span>@endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap justify-end gap-1.5">
                                <a href="{{ route('admin.guidebook.berkas', $g) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold hover:bg-gray-50">{{ $g->adalahPdf() ? 'Pratinjau' : 'Unduh' }}</a>
                                @if ($g->is_active)
                                    <form method="POST" action="{{ route('admin.guidebook.nonaktifkan', $g) }}">@csrf<button class="px-3 py-1.5 rounded-lg bg-amber-500 text-white text-xs font-semibold">Nonaktifkan</button></form>
                                @else
                                    <form method="POST" action="{{ route('admin.guidebook.aktifkan', $g) }}">@csrf<button class="px-3 py-1.5 rounded-lg bg-green-600 text-white text-xs font-semibold">Aktifkan</button></form>
                                @endif
                                <form method="POST" action="{{ route('admin.guidebook.destroy', $g) }}" onsubmit="return confirm('Hapus guidebook ini beserta berkasnya?{{ $g->is_active ? ' Ini guidebook AKTIF: panel pendaftar akan hilang.' : '' }}')">@csrf @method('DELETE')<button class="px-3 py-1.5 rounded-lg bg-red-500 text-white text-xs font-semibold">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400">Belum ada guidebook yang diunggah.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6 mt-6">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900">Minat per program studi</h3>
        <p class="text-xs text-gray-500 mb-4">Pendaftar yang membuka guidebook, dikelompokkan menurut program studi Pilihan 1.</p>
        <ul class="space-y-3 text-sm">
            @forelse ($perProdi as $r)
                @php $pp = $r->total ? round($r->membuka / $r->total * 100) : 0; @endphp
                <li>
                    <div class="flex justify-between gap-3"><span class="truncate">{{ $r->namaProdi }}</span><span class="font-semibold shrink-0">{{ $r->membuka }} / {{ $r->total }}</span></div>
                    <div class="h-2 rounded-full bg-gray-100 mt-1"><div class="h-2 rounded-full bg-blue-500" style="width: {{ $pp }}%"></div></div>
                </li>
            @empty
                <li class="text-gray-400">Belum ada data.</li>
            @endforelse
        </ul>
    </div>

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900">Aktivitas terbaru</h3>
        <p class="text-xs text-gray-500 mb-4">15 kejadian terakhir.</p>
        <ul class="divide-y divide-gray-100 text-sm">
            @forelse ($terbaru as $a)
                <li class="py-2.5 flex justify-between gap-3">
                    <span class="truncate"><b>{{ $a->user?->nama_lengkap ?? 'Pengguna dihapus' }}</b> <span class="text-gray-500">· {{ $labelAksi[$a->aksi] ?? $a->aksi }}{{ $a->sumber ? ' (' . $a->sumber . ')' : '' }}</span></span>
                    <span class="text-xs text-gray-400 shrink-0">{{ $a->created_at?->format('d M H:i') }}</span>
                </li>
            @empty
                <li class="py-4 text-gray-400">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
