<?php

namespace App\Observers;

use App\Mail\ContactUsMail;
use App\Models\ContactUs;
use App\Services\MailboxLayerService;

use Log;
use Mail;
use MailJet;

class ContactObserver
{
    private $service;

    public function __construct(MailboxLayerService $mailbox_layer_service)
    {
        $this->service = $mailbox_layer_service;
    }

    public function creating(ContactUs $contact) {
        $meta = $contact->metadata;
        $data = $this->service->getEmailVerificationInfo($contact->email);
        $meta['mailboxlayer'] = $data;
        $contact->meta = $meta;
    }

    public function created(ContactUs $contact)
    {
        Mail::to('info@bspdx.com', 'BalanceCloud Administrator')
            ->send(new ContactUsMail($contact));
    }
}
