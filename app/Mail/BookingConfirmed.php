<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment; // Import this
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf; // Import the PDF facade

class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Booking Confirmed - Lynn Wedding Shop',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_confirmed', // This is the gold/styled email body
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        // Generate the PDF using the 'emails.receipt' view we created earlier
        $pdf = Pdf::loadView('emails.receipt', ['booking' => $this->booking])
                  ->setPaper('a4', 'portrait')
                  ->output();

        return [
            Attachment::fromData(fn () => $pdf, 'Invoice-BK-' . $this->booking->id . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
