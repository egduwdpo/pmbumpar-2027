<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Jangan dibuat ShouldQueue: kata sandi baru akan ikut tersimpan di tabel jobs. */
class PasswordBerhasilDiubahMail extends Mailable
{
    public function __construct(
        public string $nama,
        public string $email,
        public ?string $passwordBaru,
        public string $waktu,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kata Sandi Berhasil Diubah - PMB UMPAR');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-berhasil-diubah');
    }
}