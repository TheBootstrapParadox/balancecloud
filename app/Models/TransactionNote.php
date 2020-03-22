<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionNote extends Model
{
  protected $fillable = ['transaction_id', 'note'];
  protected $attributes = [
    'note' => '',
  ];
  protected $hidden = ['transaction_id','created_at','updated_at','deleted_at'];
}
