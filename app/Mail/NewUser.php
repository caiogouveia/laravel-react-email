<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Maantje\ReactEmail\ReactMailable;
use Maantje\ReactEmail\ReactMailView;

class NewUser extends Mailable
{
    use Queueable, SerializesModels;
    use ReactMailView; // or use \Maantje\ReactEmail\ReactMailView

    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct($user = null)
    {
        $this->user = $user ?? (object) [
            'name' => 'Usuário Teste'
        ];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New User',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'new-user.tsx',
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
