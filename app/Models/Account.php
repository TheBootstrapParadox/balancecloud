<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use HasUuids, Softdeletes;
    public $incrementing = false;
    protected $fillable = ['owner_id', 'name', 'account_type_id', 'starting_balance', 'order'];
    protected $hidden = ['owner_id', 'created_at', 'updated_at', 'deleted_at'];
    protected $casts = [
        'deleted_at' => 'datetime',
    ];
    protected $attributes = [
        'order' => 1
    ];

    // Relationships

    public function owner()
    {
        return $this->belongsTo(User::class);
    }

    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class)->orderBy('transaction_date', 'desc');
    }

    public function balance()
    {
        return $this->hasOne(CurrentBalance::class);
    }
}
