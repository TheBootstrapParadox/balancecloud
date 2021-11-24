<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecurringTransaction extends Model
{
    protected $fillable = [
      'name',                     // Title of recurring transaction
      'description',              // Description of recurring transaction
      'frequency',                // Every how often, e.g. <frequency> <iterator>, or every 6 weeks
      'iterator',                 // How often, i.e., hourly, daily, weekly, monthly, yearly
      'create_prior_to_iterator', // When should this appear on your balance sheet?
      'start',                    // Start recurring then?
      'end',                      // End recurring when?
      'account_id',               // Account ID for this recurring transaction
      'transaction_name_id',      // The name of every physical transaction made 
      'type',                     // Withdrawal or Deposit?
      'amount',                   // Amount of recurring transaction
      'cleared',                  // If the transaction will be marked as cleared at creation time.
    ];

    protected $hidden = [
      'account_id',
      'created_at',
      'updated_at',
      'deleted_at'
    ];
    protected $with = [
      'transactionName',
      'account.owner'
    ];
    protected $dates = [
      'created_at',
      'updated_at',
      'deleted_at',
      'start',
      'end',
      'last_run'
    ];
    protected $casts = [
      'create_prior_to_iterator' => 'float',
      'cleared' => 'boolean'
    ];

    public function transactionName() {
      return $this->belongsTo(TransactionName::class);
    }
  
    public function account() {
      return $this->belongsTo(Account::class);
    }
}