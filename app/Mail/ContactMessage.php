<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessage extends Mailable
{
    //

    /**
     * @param  array<string, string>  $data
     */
    public function __construct(public readonly array $data)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Galeri Sekolah] '.($this->data['subject'] ?? 'Pesan baru'),
            replyTo: [$this->data['email']],
        );
    }

    public function content(): Content
    {
        $body = nl2br(e($this->data['message'] ?? ''));

        return new Content(htmlString: <<<HTML
            <h2>Pesan dari halaman kontak</h2>
            <p><strong>Nama:</strong> {$this->escape('name')}</p>
            <p><strong>Email:</strong> {$this->escape('email')}</p>
            <p><strong>Subjek:</strong> {$this->escape('subject')}</p>
            <hr>
            <div>{$body}</div>
            HTML);
    }

    private function escape(string $key): string
    {
        return e($this->data[$key] ?? '-');
    }
}
