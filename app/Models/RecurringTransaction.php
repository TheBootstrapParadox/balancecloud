<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

use App\Traits\HasUuid as HasUuids;

class RecurringTransaction extends Model
{
    use HasUuids, LogsActivity, SoftDeletes;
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
      'created_at',
      'updated_at',
      'deleted_at'
    ];
    protected $with = [
      'transactionName',
      'account.owner'
    ];
    protected $casts = [
      'start' => 'datetime',
      'end' => 'datetime',
      'last_run' => 'datetime',
      'created_at' => 'datetime',
      'updated_at' => 'datetime',
      'deleted_at' => 'datetime',
      'frequency' => 'integer',
      'iterator' => 'string',
      'amount' => 'float',
      'create_prior_to_iterator' => 'float',
      'cleared' => 'boolean'
    ];

    public function transactionName() {
      return $this->belongsTo(TransactionName::class);
    }

    public function account() {
      return $this->belongsTo(Account::class);
    }

    public function getActivitylogOptions(): LogOptions {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'frequency', 'iterator', 'create_prior_to_iterator', 'start', 'end', 'type', 'amount', 'cleared'])
            ->logOnlyDirty();
    }
}
