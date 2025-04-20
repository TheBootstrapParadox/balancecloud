<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Carbon\Carbon;

class Transaction extends Model
{
    use HasUuids, SoftDeletes;
    public $incrementing = false;
    protected $fillable = [
        'account_id',
        'recurring_transaction_id',
        'type',
        'transaction_date',
        'name',
        'transaction_name_id',
        'amount',
        'cleared'
    ];
    protected $hidden = ['account_id', 'created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'deleted_at' => 'datetime',
        // 'transaction_date' => 'date',
        'cleared' => 'boolean'
    ];
    protected $with = ['transactionName'];

    // Relationships
    public function transactionName()
    {
        return $this->belongsTo(TransactionName::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function notes()
    {
        return $this->hasOne(TransactionNote::class);
    }

    public function getTransactionDateStringAttribute()
    {
        $c = new Carbon($this->transaction_date);
        return $c->toDayDateTimeString();
    }
}
