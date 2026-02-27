<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public $reason;

    public $messageText;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $reason, $messageText)
    {
        $this->user = $user;
        $this->reason = $reason;
        $this->messageText = $messageText;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '退会手続き',
        );
    }

    public function build()
    {
        return $this->subject('退会完了のお知らせ')->view('mail.subscription_cancelled');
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
