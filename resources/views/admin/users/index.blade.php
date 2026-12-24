@extends('admin.layouts.app')
@section('title', 'Kelola Admin')
@section('page-title', 'Kelola Admin')

@section('content')
@include('admin.partials.flash')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold">Tambah admin</a>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
            <tr><th class="px-4 py-3 text-left">Nama</th><th class="px-4 py-3 text-left">Peran</th><th class="px-4 py-3 text-left">Fakultas / Prodi</th><th class="px-4 py-3 text-left">Akses halaman</th><th></th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($admins as $a)
                <tr>
                    <td class="px-4 py-3"><p class="font-semibold">{{ $a->nama_lengkap }}</p><p class="text-xs text-gray-500">{{ $a->email }}</p></td>
                    <td class="px-4 py-3">{{ $a->role }}</td>
                    <td class="px-4 py-3">{{ $a->fakultas ?? ($prodi[$a->kode_prodi] ?? '-') }}</td>
                    <td class="px-4 py-3 text-xs">{{ $a->role === 'super-admin' ? 'Semua' : collect($a->halamanDiizinkan())->map(fn ($k) => $a::daftarHalaman()[$k][0])->implode(', ') }}</td>
                    <td class="px-4 py-3">
                        @if ($a->is(auth()->user()))
                            <p class="text-right text-gray-400">Akun Anda</p>
                        @else
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('admin.users.edit', $a) }}" class="text-blue-600 font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $a) }}" onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 font-semibold">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $admins->links() }}</div>
@endsection
