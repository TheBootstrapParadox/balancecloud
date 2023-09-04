<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TransactionRepeat extends Model
{
    use HasUuid;
    public $incrementing = false;
}
