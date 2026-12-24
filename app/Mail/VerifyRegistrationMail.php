<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class VerifyRegistrationMail extends Mailable
{
    public $nama;
    public $nomor_registrasi;
    public $kode;
    public $menit;

    public function __construct($nama, $nomor_registrasi, $kode, $menit = null)
    {
        $this->nama = $nama;
        $this->nomor_registrasi = $nomor_registrasi;
        $this->kode = $kode;
        $this->menit = $menit ?? config('pmb.otp_menit');
    }

    public function build()
    {
        return $this->subject('Verifikasi Email Pendaftaran Anda')
                    ->view('emails.verify-registration')
                    ->with([
                        'nama'             => $this->nama,
                        'nomor_registrasi' => $this->nomor_registrasi,
                        'kode'             => $this->kode,
                        'menit'            => $this->menit,
                    ]);
    }
}