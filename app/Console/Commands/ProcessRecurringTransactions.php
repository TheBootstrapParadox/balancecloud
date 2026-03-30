<?php

namespace App\Console\Commands;

use App\Models\RecurringTransaction;
use App\Services\RecurringTransactionsService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessRecurringTransactions extends Command
{
    protected $signature = 'recurring-transactions:process';
    protected $description = 'Generate transactions from recurring transaction templates based on their schedule';

    public function handle(RecurringTransactionsService $service)
    {
        $processed = 0;
        $failed = 0;

        $recurringTransactions = $service->fetchRecurringTransactions();

        foreach ($recurringTransactions as $recurring) {
            try {
                $nextRunDate = $this->calculateNextRunDate($recurring);

                if ($nextRunDate && $nextRunDate->isPast()) {
                    $service->addTransactionFromRecurringTransaction($recurring, $nextRunDate);
                    $processed++;
                }
            } catch (\Exception $e) {
                $this->error("Failed to process recurring transaction {$recurring->id}: {$e->getMessage()}");
                $failed++;
            }
        }

        $this->info("Processed $processed recurring transactions. $failed failed.");
    }

    private function calculateNextRunDate(RecurringTransaction $recurring): ?Carbon
    {
        $lastRun = $recurring->last_run ? Carbon::createFromTimestamp($recurring->last_run) : $recurring->start;

        if ($recurring->end && $lastRun->isAfter($recurring->end)) {
            return null;
        }

        $nextRun = $lastRun->copy();

        switch ($recurring->iterator) {
            case 'daily':
                $nextRun->addDays($recurring->frequency);
                break;
            case 'weekly':
                $nextRun->addWeeks($recurring->frequency);
                break;
            case 'monthly':
                $nextRun->addMonths($recurring->frequency);
                break;
            case 'yearly':
                $nextRun->addYears($recurring->frequency);
                break;
            default:
                return null;
        }

        return $nextRun;
    }
}
