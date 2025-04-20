<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;
use Illuminate\Database\Eloquent\Model;

class TransactionRepeat extends Model
{
    use HasUuids;
    public $incrementing = false;
}
