<?php

namespace App\Services;

use App\Models\TransactionName;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TransactionNamesService {

    public function moveTransactionNamesTo(String $destination_transaction_name_id, Array $source_transaction_name_ids) {
      $destination = TransactionName::find($destination_transaction_name_id);

      $sources = TransactionName::whereIn('id', $source_transaction_name_ids)->get();

      $sources->each(function($transaction_name) use ($destination) {
          $transaction_name->transactions->each(function($transaction) use ($destination) {
              $transaction->name = $destination->name;
              $transaction->transaction_name_id = $destination->id;
              $transaction->save();
          });
          $transaction_name->delete();
      });
      
      return $destination->makeVisible('transactions');
    }

}
