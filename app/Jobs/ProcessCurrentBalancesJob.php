<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Account;
use App\Services\BalanceService;

use Log;

class ProcessCurrentBalancesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $threshold = 1; // threshold in seconds before reporting

    private $service;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->service = new BalanceService;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $overall_start = microtime(true);
        $account_processing_metrics = [];
        $accounts = Account::all()->each(function($account) use (&$account_processing_metrics) {
            UpdateSingleAccountBalanceJob::dispatch($account);
        });
        $overall_end = microtime(true);
        $overall_total = round(($overall_end - $overall_start), 3);

        if ($overall_total >= $this->threshold) {
            Log::channel('balance')->info("Processing All Balances took {$overall_total}s");
            if (sizeof($account_processing_metrics) > 0) {
                foreach ($account_processing_metrics as $metric) {
                    Log::channel('balance')->debug("Account {$metric['account_id']}: {$metric['total_ms']}ms");
                }
            }
        }
    }
}
