@extends('admin.layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran Registrasi Ulang')

@section('content')
@include('admin.partials.flash')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <form method="GET" class="flex gap-2">
        <select name="status" class="rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">Semua status</option>
            @foreach (['settlement' => 'Lunas', 'pending' => 'Menunggu bayar', 'expire' => 'Kedaluwarsa', 'cancel' => 'Dibatalkan', 'deny' => 'Ditolak'] as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm">Filter</button>
    </form>
    <p class="text-sm text-gray-600">Lunas: <b>{{ $jumlahLunas }}</b> transaksi · <b>Rp{{ number_format($total, 0, ',', '.') }}</b></p>
</div>
<p class="text-xs text-gray-500 mb-3">Pendaftar yang registrasinya dibebaskan reward (Rp0) tidak punya transaksi di sini.</p>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase"><tr><th class="px-4 py-3 text-left">Waktu</th><th class="px-4 py-3 text-left">Order</th><th class="px-4 py-3 text-left">Pendaftar</th><th class="px-4 py-3 text-right">Jumlah</th><th class="px-4 py-3 text-left">Status</th></tr></thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($payments as $p)
                <tr>
                    <td class="px-4 py-3 text-xs">{{ $p->created_at?->format('d M Y H:i') }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $p->order_id }}</td>
                    <td class="px-4 py-3">@if ($p->user)<a class="text-primary-600" href="{{ route('admin.pendaftar.show', $p->user_id) }}">{{ $p->user->nama_lengkap }}</a>@else - @endif</td>
                    <td class="px-4 py-3 text-right">Rp{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td class="px-4 py-3"><span class="text-xs rounded-full px-2.5 py-1 {{ $p->status_transaksi === 'settlement' ? 'bg-green-100 text-green-700' : 'bg-gray-100' }}">{{ $p->status_transaksi }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection
