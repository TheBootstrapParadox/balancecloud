<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionNote extends Model
{
    protected $hidden = ['transaction_id','created_at','updated_at','deleted_at'];
}
