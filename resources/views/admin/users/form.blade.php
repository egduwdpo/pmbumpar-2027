@extends('admin.layouts.app')
@section('title', $admin->exists ? 'Edit Admin' : 'Tambah Admin')
@section('page-title', $admin->exists ? 'Edit Admin' : 'Tambah Admin')

@section('content')
@php
    $input = 'w-full rounded-lg border border-gray-200 px-3 py-2 text-sm';
    $role  = old('role', $admin->role);
    $akses = old('akses', $admin->exists ? $admin->halamanDiizinkan() : $bawaan[$role]);
@endphp
<form method="POST" action="{{ $admin->exists ? route('admin.users.update', $admin) : route('admin.users.store') }}"
      x-data="{ role: @js($role), akses: @js($akses), bawaan: @js($bawaan), tersedia: @js($tersedia) }"
      class="max-w-xl bg-white rounded-2xl shadow-lg border border-gray-100 p-6 space-y-4">
    @csrf
    @if ($admin->exists) @method('PUT') @endif

    @foreach (['nama_lengkap' => 'Nama lengkap', 'email' => 'Email (dipakai untuk login)', 'no_whatsapp' => 'No. WhatsApp'] as $field => $label)
        <label class="block text-sm font-medium text-gray-700">{{ $label }}
            <input type="{{ $field === 'email' ? 'email' : 'text' }}" name="{{ $field }}" value="{{ old($field, $admin->$field) }}" required class="mt-1 {{ $input }}">
            @error($field)<span class="text-xs text-red-600">{{ $message }}</span>@enderror
        </label>
    @endforeach

    <label class="block text-sm font-medium text-gray-700">Peran
        <select name="role" x-model="role" @change="akses = [...bawaan[role]]" class="mt-1 {{ $input }}">
            @foreach ($peran as $r)<option value="{{ $r }}" @selected($role === $r)>{{ ucwords(str_replace('-', ' ', $r)) }}</option>@endforeach
        </select>
        @error('role')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="block text-sm font-medium text-gray-700" x-show="role === 'admin-fakultas'">Fakultas
        <select name="fakultas" class="mt-1 {{ $input }}">
            <option value="">Pilih fakultas</option>
            @foreach ($fakultasList as $f)<option value="{{ $f }}" @selected(old('fakultas', $admin->fakultas) === $f)>{{ $f }}</option>@endforeach
        </select>
        @error('fakultas')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
    </label>

    <label class="block text-sm font-medium text-gray-700" x-show="role === 'admin-prodi'">Program studi
        <select name="kode_prodi" class="mt-1 {{ $input }}">
            <option value="">Pilih prodi</option>
            @foreach ($prodiList as $p)<option value="{{ $p->kodeProdi }}" @selected(old('kode_prodi', $admin->kode_prodi) === $p->kodeProdi)>{{ $p->namaProdi }} ({{ $p->jenjang }})</option>@endforeach
        </select>
        @error('kode_prodi')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
    </label>

    <fieldset x-show="role !== 'super-admin'">
        <legend class="text-sm font-medium text-gray-700 mb-2">Halaman yang boleh diakses</legend>
        <div class="grid sm:grid-cols-2 gap-2">
            @foreach ($halaman as $k => [$label])
                <label class="flex items-center gap-2 text-sm" x-show="tersedia[role].includes('{{ $k }}')">
                    <input type="checkbox" name="akses[]" value="{{ $k }}" x-model="akses" :disabled="! tersedia[role].includes('{{ $k }}')">
                    {{ $label }}
                </label>
            @endforeach
        </div>
        @error('akses')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
    </fieldset>
    <p class="text-sm text-gray-500" x-show="role === 'super-admin'">Super admin otomatis bisa mengakses semua halaman.</p>

    <label class="block text-sm font-medium text-gray-700">Kata sandi {{ $admin->exists ? '(kosongkan jika tidak diganti)' : '' }}
        <input type="password" name="password" autocomplete="new-password" @required(! $admin->exists) class="mt-1 {{ $input }}">
        @error('password')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
    </label>
    <label class="block text-sm font-medium text-gray-700">Ulangi kata sandi
        <input type="password" name="password_confirmation" autocomplete="new-password" class="mt-1 {{ $input }}">
    </label>

    <div class="flex gap-2">
        <button class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-semibold">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-sm">Batal</a>
    </div>
</form>
@endsection
