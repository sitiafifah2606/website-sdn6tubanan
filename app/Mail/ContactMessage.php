<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    public function __construct(array $contact)
    {
        $this->contact = $contact;
    }

    public function build()
    {
        return $this->subject('Pesan Kontak Baru: ' . $this->contact['subject'])
                    ->replyTo($this->contact['email'], $this->contact['name'])
                    ->view('emails.contact-message');
    }
}
