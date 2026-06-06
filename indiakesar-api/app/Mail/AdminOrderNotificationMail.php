<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminOrderNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $customerName;
    public string $customerEmail;
    public string $customerPhone;
    public string $orderId;
    public float $amountPaid;
    public string $shippingAddress;
    public string $productDetails;

    /**
     * Create a new message instance.
     */
    public function __construct(
        string $customerName,
        string $customerEmail,
        string $customerPhone,
        string $orderId,
        float $amountPaid,
        string $shippingAddress,
        string $productDetails
    ) {
        $this->customerName = $customerName;
        $this->customerEmail = $customerEmail;
        $this->customerPhone = $customerPhone;
        $this->orderId = $orderId;
        $this->amountPaid = $amountPaid;
        $this->shippingAddress = $shippingAddress;
        $this->productDetails = $productDetails;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'NEW SAFFRON ORDER CAPTURED - ₹' . number_format($this->amountPaid, 2),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-notification',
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
