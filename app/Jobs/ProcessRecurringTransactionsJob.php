<?php

namespace App\Jobs;

use App\Services\RecurringTransactionsService;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Carbon\Carbon;

class ProcessRecurringTransactionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $service;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->service = new RecurringTransactionsService;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $recurring_transactions = $this->service->fetchRecurringTransactions();
        $recurring_transactions->each(function ($rc) {
            $min_datetime = $this->getTransactionDate((float)$rc->create_prior_to_iterator, $rc->frequency, $rc->iterator, $rc->last_run ?? $rc->start);
            $now = Carbon::now();
            if ($now->greaterThanOrEqualTo($min_datetime)) {
                if ($rc->end && $min_datetime->greaterThan($rc->end)) {
                    return;
                }
                CreateTransactionFromRecurringTransactionJob::dispatch($rc, $min_datetime);
            }
        });
    }

    public function getTransactionDate(float $create_prior_to, int $frequency, string $iterator, $latest): Carbon
    {
        switch ($iterator) {
            case 'daily':
                $min_datetime = $latest->addDays($frequency);
                break;
            case 'weekly':
                $min_datetime = $latest->addWeeks($frequency);
                break;
            case 'monthly':
                $min_datetime = $latest->addMonths($frequency);
                break;
            case 'yearly':
                $min_datetime = $latest->addYears($frequency);
                break;
            default:
                throw new \InvalidArgumentException("Unsupported recurring transaction iterator: {$iterator}");
        }
        // create_prior_to_iterator is always in days, regardless of iterator, so a
        // transaction never sits days/weeks/months/years ahead of its due date.
        return $min_datetime->subDays($create_prior_to);
    }
}
