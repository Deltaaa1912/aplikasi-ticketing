<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;
    public string $statusLabel;
    public ?string $resolutionNote;

    public function __construct(Ticket $ticket, ?string $resolutionNote = null)
    {
        $this->ticket = $ticket;
        $this->statusLabel = strtolower($ticket->status) === 'closed' ? 'Ditutup (Closed)' : 'Selesai Ditangani (Resolved)';
        $this->resolutionNote = $resolutionNote;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Helpdesk IT DJKI] Tiket {$this->ticket->ticket_number} — {$this->statusLabel}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-completed',
        );
    }
}
