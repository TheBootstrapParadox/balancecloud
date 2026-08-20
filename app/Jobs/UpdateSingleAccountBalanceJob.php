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

class UpdateSingleAccountBalanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $threshold = 1.0; // threshold in seconds before reporting
    private $service;
    private $account;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($account)
    {
        $this->account = $account instanceof Account ? $account : Account::find($account);
        $this->service = new BalanceService;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
      if (! $this->account) {
        return;
      }

      $single_start = microtime(true);
      $this->service->updateBalanceForAccount($this->account->id);
      $single_end = microtime(true);
      $single_total = round(($single_end - $single_start), 3);
      if ($single_total >= $this->threshold) {
        Log::channel('balance')->info("Processing Balance for '{$this->account->id}' took {$single_total}s");
      }
    }
}
