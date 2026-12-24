<?php

namespace App\Http\Controllers;

use App\Mail\VerifyRegistrationMail;
use App\Models\AsalInstitusi;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AuthRegisterController extends Controller
{
    public function showRegisterForm(Request $request)
    {
        return $this->akunTertunda($request) ? redirect()->route('aktivasi.show') : view('pmb.jalur');
    }

    public function showRegulerForm(Request $request)
    {
        if ($this->akunTertunda($request)) {
            return redirect()->route('aktivasi.show');
        }
        $jenjang = in_array($request->query('jenjang'), config('pmb.jenjang'), true) ? $request->query('jenjang') : 'S1';

        return view('auth.register', compact('jenjang'));
    }

    private function akunTertunda(Request $request): bool
    {
        if ($request->boolean('baru')) {
            $request->session()->forget('aktivasi_user_id');
        }
        $user = User::find($request->session()->get('aktivasi_user_id'));

        return $user && ! $user->is_verified;
    }

    public function institusi(Request $request)
    {
        $tipe = $request->query('jenjang') === 'S1' ? 'sekolah' : 'universitas';
        $q    = trim((string) $request->query('q', ''));

        $rows = AsalInstitusi::where('tipe', $tipe)
            ->where('is_active', true)
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', '%' . $q . '%'))
            ->orderBy('nama')
            ->limit(25)
            ->get(['id', 'nama']);

        return response()->json($rows);
    }

    public function register(Request $request)
    {
        // Daftar ulang dengan email dan sandi yang sama, tapi belum aktivasi: lanjut ke OTP
        $lama = User::where('email', $request->input('email'))->first();
        if ($lama && $lama->role === 'user' && ! $lama->is_verified
            && Hash::check((string) $request->input('password'), $lama->password)) {
            $request->session()->put('aktivasi_user_id', $lama->id);
            if (! $lama->otp_expires_at || $lama->otp_expires_at->isPast()) {
                $this->kirimAktivasi($lama);
            }

            return redirect()->route('aktivasi.show');
        }

        $data = $request->validate([
            'nama_lengkap'      => 'required|string|max:150',
            'email'             => 'required|email|max:190|unique:users,email',
            'no_whatsapp'       => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'jenjang'           => 'required|in:S1,S2,S3',
            'asal_institusi_id' => 'nullable|integer|exists:asal_institusis,id',
            'asal_manual'       => 'nullable|string|max:150',
            'password'          => 'required|string|min:8|max:100',
            'setuju'            => 'accepted',
        ], [
            'email.unique'      => 'Alamat email ini sudah terdaftar. Silakan masuk.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
            'setuju.accepted'   => 'Anda harus menyetujui pernyataan di atas.',
        ]);

        $nomor = WhatsAppService::normalisasi($data['no_whatsapp']);
        $dipakai = User::all(['id', 'no_whatsapp'])
            ->contains(fn ($u) => WhatsAppService::normalisasi($u->no_whatsapp) === $nomor);
        if ($dipakai) {
            throw ValidationException::withMessages(['no_whatsapp' => 'Nomor WhatsApp ini sudah dipakai akun lain.']);
        }

        $institusi = null;
        $manual    = false;
        if (! empty($data['asal_institusi_id'])) {
            $institusi = AsalInstitusi::find($data['asal_institusi_id']);
            $namaAsal  = $institusi->nama;
        } else {
            $namaAsal = trim((string) ($data['asal_manual'] ?? ''));
            $manual   = true;
            if ($namaAsal === '') {
                throw ValidationException::withMessages([
                    'asal_institusi_id' => $data['jenjang'] === 'S1' ? 'Pilih asal sekolah Anda dari daftar.' : 'Pilih asal universitas Anda dari daftar.',
                ]);
            }
        }

        $user = User::create([
            'username'              => $data['email'],
            'email'                 => $data['email'],
            'password'              => $data['password'],
            'nama_lengkap'          => $data['nama_lengkap'],
            'no_whatsapp'           => $data['no_whatsapp'],
            'role'                  => 'user',
            'jenjang'               => $data['jenjang'],
            'asal_institusi_id'     => $institusi?->id,
            'asal_institusi_nama'   => $namaAsal,
            'asal_institusi_manual' => $manual,
        ]);

        $user->nomor_registrasi = 'UMPAR-' . str_pad((string) $user->id, 6, '0', STR_PAD_LEFT);
        $user->save();

        $this->kirimAktivasi($user);

        $request->session()->put('aktivasi_user_id', $user->id);

        return redirect()->route('aktivasi.show');
    }

    /** Kode enam angka ke WhatsApp dan email. */
    public function kirimAktivasi(User $user): void
    {
        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->forceFill([
            'otp_code'       => Hash::make($kode),
            'otp_expires_at' => now()->addMinutes((int) config('pmb.otp_menit')),
            'otp_sent_at'    => now(),
            'otp_attempts'   => 0,
        ])->save();

        $pesan = "*UMPAR - Kode Aktivasi Akun PMB*\n\n"
            . "Halo *{$user->nama_lengkap}*,\n\n"
            . "Kode aktivasi Anda: *{$kode}*\n"
            . 'Berlaku ' . config('pmb.otp_menit') . " menit. Jangan bagikan kode ini kepada siapa pun.\n\n"
            . "Nomor registrasi: {$user->nomor_registrasi}";

        app(WhatsAppService::class)->kirim($user->no_whatsapp, $pesan);

        try {
            Mail::to($user->email)->send(new VerifyRegistrationMail($user->nama_lengkap, $user->nomor_registrasi, $kode));
        } catch (\Throwable $e) {
            Log::error('Email aktivasi gagal dikirim: ' . $e->getMessage());
        }
    }
}