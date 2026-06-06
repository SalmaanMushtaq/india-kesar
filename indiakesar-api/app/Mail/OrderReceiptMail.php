<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $customerName;
    public string $orderId;
    public float $amountPaid;
    public string $productDetails;

    /**
     * Create a new message instance.
     */
    public function __construct(string $customerName, string $orderId, float $amountPaid, string $productDetails)
    {
        $this->customerName = $customerName;
        $this->orderId = $orderId;
        $this->amountPaid = $amountPaid;
        $this->productDetails = $productDetails;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Saffron Order Receipt - India Kesar Company',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-receipt',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
