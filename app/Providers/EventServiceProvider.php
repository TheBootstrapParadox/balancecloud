<?php

namespace App\Providers;

use App\Events\LoggedIn;
use App\Listeners\SendWelcomeEmail;
use App\Models\ContactUs;
use App\Models\Transaction;
use App\Observers\ContactObserver;
use App\Observers\TransactionObserver;

use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
          SendWelcomeEmail::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        ContactUs::observe($this->app->make(ContactObserver::class));
        Transaction::observe(TransactionObserver::class);

    }
}
