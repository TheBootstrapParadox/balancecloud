<?php

namespace App\Listeners;

use App\Events\LoggedIn;
use App\Models\User;
use App\Mail\NewUser;
use App\Mail\UserSignup;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use Illuminate\Support\Facades\Mail;


class SendWelcomeEmail
{

    public $user;
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Handle the event.
     *
     * @param  LoggedIn  $event
     * @return void
     */
    public function handle(LoggedIn $event)
    {
      $user = $event->user;
      Mail::to($user)->send(new NewUser($user));
      Mail::to('info@bspdx.com', 'BalanceCloud Administrator')
        ->send(new UserSignup($user));
      return $user;
    }
}
