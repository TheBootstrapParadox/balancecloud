<?php

namespace App\Observers;

use App\Mail\ContactUsMail;
use App\Models\ContactUs;

use Log;
use Mail;

class ContactObserver
{
    /**
     * Handle the models contact "created" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function created(ContactUs $contact)
    {
        Log::debug($contact);
        Mail::to('info@bspdx.com','BalanceCloud Administrator')
          ->send(new ContactUsMail($contact));
    }

    /**
     * Handle the models contact "updated" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function updated(ContactUs $contact)
    {
        //
    }

    /**
     * Handle the models contact "deleted" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function deleted(ContactUs $contact)
    {
        //
    }

    /**
     * Handle the models contact "restored" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function restored(ContactUs $contact)
    {
        //
    }

    /**
     * Handle the models contact "force deleted" event.
     *
     * @param  \App\Models\ContactUs  $contact
     * @return void
     */
    public function forceDeleted(ContactUs $contact)
    {
        //
    }


}
