<?php

namespace App\Mail;

use App\Models\ContactUs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ContactUs $contact)
    {
        $this->contact = $contact;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $meta = json_decode($this->contact->meta);
        return $this
          ->subject("BalanceCloud Message: {$this->contact->subject}")
          ->replyTo($this->contact->email)
          ->view('mail.html.contact-us',
          [
            'meta' => $meta
          ]
        );
    }
}
