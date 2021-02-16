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
            $single_start = microtime(true);
            $this->service->updateBalanceForAccount($account->id);
            $single_end = microtime(true);
            $single_total = round(($single_end - $single_start), 3);
            if ($single_total >= $this->threshold) {
              array_push($account_processing_metrics, [
                'account_id' => $account->id,
                'total_ms' => $single_total * 1000,
              ]);
            }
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
