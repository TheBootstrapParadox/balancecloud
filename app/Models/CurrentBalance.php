<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;
use Illuminate\Database\Eloquent\Model;


class CurrentBalance extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $fillable = ['account_id', 'amount', 'future_amount'];
    protected $hidden = ['id', 'created_at','updated_at','deleted_at'];
    protected $attributes = [
      'amount' => 0,
      'future_amount' => 0,
    ];

}
