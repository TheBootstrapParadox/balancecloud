<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;


class CurrentBalance extends Model
{
    use HasUuid;

    public $incrementing = false;
    protected $fillable = ['account_id', 'amount', 'future_amount'];
    protected $hidden = ['id', 'created_at','updated_at','deleted_at'];
    protected $attributes = [
      'amount' => 0,
      'future_amount' => 0,
    ];

}
