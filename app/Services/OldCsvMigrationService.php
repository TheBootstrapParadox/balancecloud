<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionNote;
use Illuminate\Support\Carbon;

class OldCsvMigrationService {

  private $transactions, $accounts;

  // public function __construct(TransactionsService $transactions_service, AccountsService $accounts_service) {
  //   $this->transactions = $transactions_service;
  //   $this->accounts = $accounts_service;
  // }

  public function getCsvData($csv) {
    $contents = $csv->openFile('r');
    $header = $contents->fgetcsv();
    // Date, Transaction, Amount, Cleared, Notes
    $idx_date = array_search('Date', $header);
    $idx_transaction = array_search('Transaction', $header);
    $idx_amount = array_search('Amount', $header);
    $idx_cleared = array_search('Cleared?', $header);
    $idx_notes = array_search('Notes', $header);

    $collection = [];
    while ($line = $contents->fgetcsv()) {
      if (sizeof($line) >= 4) {
        array_push($collection, [
          'date' => $line[$idx_date],
          'transaction' => $line[$idx_transaction],
          'amount' => $line[$idx_amount],
          'cleared' => $line[$idx_cleared],
          'notes' => $line[$idx_notes],
        ]);
      }
    }
    return $collection;
  }

  public function migrateCsv($csv, $account_id) {
    $contents = $csv->openFile('r');
    $header = $contents->fgetcsv();
    // Date, Transaction, Amount, Cleared, Notes
    $idx_date = array_search('Date', $header);
    $idx_transaction = array_search('Transaction', $header);
    $idx_amount = array_search('Amount', $header);
    $idx_cleared = array_search('Cleared?', $header);
    $idx_notes = array_search('Notes', $header);

    while ($line = $contents->fgetcsv()) {
      if (sizeof($line) >= 4) {
        $cleared = ($line[$idx_cleared] == 'Yes');
        $date = $line[$idx_date];
        if (preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
          $date .= "T12:00:00Z";
        }
        $date = new Carbon($date);
        $transaction = Transaction::create([
          'account_id' => $account_id,
          'type' => $line[$idx_amount] >= 0 ? 'deposit' : 'withdrawal',
          'transaction_date' => $date,
          'name' => $line[$idx_transaction],
          'amount' => abs((double) $line[$idx_amount]),
          'cleared' => $cleared
        ]);
        if ($line[$idx_notes]) {
          TransactionNote::create([
            'transaction_id' => $transaction->id,
            'note' => $line[$idx_notes]
          ]);
        }
      }
    }
    return true;
  }

}
