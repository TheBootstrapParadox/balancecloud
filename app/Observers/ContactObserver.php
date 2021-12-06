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

    /**
     * Add service
     * @param \App\Services\MailboxLayerService  $mailbox_layer_service  injected
     * @return void
     */
    public function __construct(MailboxLayerService $mailbox_layer_service)
    {
        $this->service = $mailbox_layer_service;
    }

    /**
     * Handle the models contact "created" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function created(ContactUs $contact)
    {
        $data = $this->service->getEmailVerificationInfo($contact->email);
        $meta = json_decode($contact->meta, true);
        $meta['mailboxlayer'] = $data;

        Mail::to('info@bspdx.com', 'BalanceCloud Administrator')
            ->send(new ContactUsMail($contact));
    }
}
