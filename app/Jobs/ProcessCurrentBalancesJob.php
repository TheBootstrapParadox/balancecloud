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
        Log::channel('balance')->debug('ProcessCurrentBalancesJob --');
        $accounts = Account::all()->each(function($account) {
            $single_start = microtime(true);
            $this->service->updateBalanceForAccount($account->id);
            $single_end = microtime(true);
            Log::channel('balance')->debug("   {$account->id} took " . round(($single_end - $single_start) / 1000) . "ms");
        });
        $overall_end = microtime(true);
        Log::channel('balance')->debug("-- ProcessCurrentBalancesJob took " . round(($overall_end - $overall_start) / 1000) . "ms");
    }
}
