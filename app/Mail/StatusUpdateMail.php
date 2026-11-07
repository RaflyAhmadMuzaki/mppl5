<?php

namespace App\Mail;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Buat instance Mailable baru untuk notifikasi perubahan status aduan.
     */
    public function __construct(
        public readonly Report $report,
        public readonly string $newStatus,
        public readonly ?string $officerNote = null,
    ) {}

    /**
     * Judul dan pengirim email notifikasi.
     */
    public function envelope(): Envelope
    {
        $statusLabel = match (strtolower($this->newStatus)) {
            'selesai', 'completed' => 'Telah Selesai Ditangani',
            'proses', 'diproses' => 'Sedang Ditindaklanjuti',
            default => 'Pembaruan Status',
        };

        return new Envelope(
            subject: "[SIMPEL] {$statusLabel}: {$this->report->ticket_id}",
        );
    }

    /**
     * Konten email menggunakan Blade view.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.status_update',
            with: [
                'report' => $this->report,
                'status' => $this->newStatus,
                'officerNote' => $this->officerNote ?: $this->report->officer_note,
            ],
        );
    }

    /**
     * Lampiran email.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
