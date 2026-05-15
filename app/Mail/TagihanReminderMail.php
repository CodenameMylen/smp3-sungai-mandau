<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TagihanReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $nama,
        public readonly string $namaTagihan,
        public readonly string $nominal,
        public readonly string $jatuhTempo,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Pengingat Tagihan Sekolah');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.tagihan-reminder');
    }
}
