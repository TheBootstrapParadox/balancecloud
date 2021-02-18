<?php

namespace App\Listeners;

use App\Models\User;
use App\Mail\WelcomeEmail;
use App\Mail\UserSignup;

use Illuminate\Auth\Events\Registered;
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
    public function handle(Registered $event)
    {
      $user = $event->user;
      if ($user->email) {
        Mail::to($user)->send(new WelcomeEmail($user));
        Mail::to('info@bspdx.com', 'BalanceCloud Administrator')
        ->send(new UserSignup($user));
      }
      return $user;
    }
}
