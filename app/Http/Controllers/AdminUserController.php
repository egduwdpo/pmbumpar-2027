<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Kelola akun staf. Aksesnya dibatasi ke super-admin lewat AdminMiddleware. */
class AdminUserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'admins' => User::whereIn('role', User::PERAN_STAF)->orderBy('role')->orderBy('nama_lengkap')->paginate(15),
            'prodi'  => ProgramStudy::pluck('namaProdi', 'kodeProdi'),
        ]);
    }

    public function create()
    {
        return $this->form(new User(['role' => 'admin-fakultas']));
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request, new User()) + ['is_verified' => true, 'email_verified_at' => now()]);

        return redirect()->route('admin.users.index')->with('success', 'Akun admin dibuat.');
    }

    public function edit(User $admin)
    {
        $this->pastikanBisaDikelola($admin);

        return $this->form($admin);
    }

    public function update(Request $request, User $admin)
    {
        $this->pastikanBisaDikelola($admin);
        $admin->update($this->validasi($request, $admin));

        return redirect()->route('admin.users.index')->with('success', 'Akun admin diperbarui.');
    }

    public function destroy(User $admin)
    {
        $this->pastikanBisaDikelola($admin);
        $admin->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun admin dihapus.');
    }

    /** Akun sendiri tidak bisa diubah di sini, agar super-admin tidak terkunci. */
    private function pastikanBisaDikelola(User $admin): void
    {
        abort_unless($admin->isStaf() && ! $admin->is(auth()->user()), 404);
    }

    private function form(User $admin)
    {
        $peran = User::PERAN_STAF;

        return view('admin.users.form', [
            'admin'        => $admin,
            'peran'        => $peran,
            'halaman'      => User::daftarHalaman(),
            'tersedia'     => collect($peran)->mapWithKeys(fn ($r) => [$r => User::halamanTersedia($r)]),
            'bawaan'       => collect($peran)->mapWithKeys(fn ($r) => [$r => User::aksesBawaan($r)]),
            'fakultasList' => ProgramStudy::select('fakultas')->distinct()->orderBy('fakultas')->pluck('fakultas'),
            'prodiList'    => ProgramStudy::orderBy('namaProdi')->get(['kodeProdi', 'namaProdi', 'jenjang']),
        ]);
    }

    private function validasi(Request $request, User $admin): array
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => ['required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
                Rule::unique('users', 'username')->ignore($admin->id)],
            'no_whatsapp'  => 'required|string|max:30',
            'role'         => ['required', Rule::in(User::PERAN_STAF)],
            'fakultas'     => ['nullable', 'required_if:role,admin-fakultas', 'exists:program_studis,fakultas'],
            'kode_prodi'   => ['nullable', 'required_if:role,admin-prodi', 'exists:program_studis,kodeProdi'],
            'akses'        => ['exclude_if:role,super-admin', 'required', 'array'],
            'akses.*'      => [Rule::in(array_keys(User::daftarHalaman()))],
            'password'     => [$admin->exists ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ], ['akses.required' => 'Centang minimal satu halaman.']);

        $data['username'] = $data['email'];
        $data['fakultas'] = $data['role'] === 'admin-fakultas' ? $data['fakultas'] : null;
        $data['kode_prodi'] = $data['role'] === 'admin-prodi' ? $data['kode_prodi'] : null;
        $data['hak_akses'] = $data['role'] === 'super-admin' ? null
            : array_values(array_intersect(User::halamanTersedia($data['role']), $data['akses']));
        unset($data['akses']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
