<?php

namespace App\Jobs;

use App\Models\RecurringTransaction;
use App\Services\RecurringTransactionsService;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;
use Log;

class CreateTransactionFromRecurringTransactionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $service;
    private $recurringTransaction;
    private $datetimeOfTransaction;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(RecurringTransaction $recurring_transaction, $datetime_of_transaction)
    {
        $this->service = new RecurringTransactionsService;
        $this->recurringTransaction = $recurring_transaction;
        $this->datetimeOfTransaction = $datetime_of_transaction;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $transaction = $this->service->addTransactionFromRecurringTransaction($this->recurringTransaction, $this->datetimeOfTransaction);
        Log::info("Created recurring transaction with Transaction ID: {$transaction->id} for {$this->datetimeOfTransaction}.");
    }
}
