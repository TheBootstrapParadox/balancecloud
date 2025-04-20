<?php

namespace App\Models;

use App\Traits\HasUuid as HasUuids;
use Illuminate\Database\Eloquent\Model;

class TransactionRepeat extends Model
{
    use HasUuids;
    public $incrementing = false;
}
