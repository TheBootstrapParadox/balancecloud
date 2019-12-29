<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrentBalance extends Model
{
    protected $fillable = ['account_id', 'amount'];
    protected $hidden = ['created_at','updated_at','deleted_at'];
    protected $attributes = [
      'amount' => 0,
    ];
}
