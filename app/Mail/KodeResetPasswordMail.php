<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class KodeResetPasswordMail extends Mailable
{
    public function __construct(
        public string $nama,
        public string $kode,
        public int $menit,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode Reset Kata Sandi - PMB UMPAR');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.kode-reset-password');
    }
}