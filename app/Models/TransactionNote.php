<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class TransactionNote extends Model
{

    use HasUuid;

    public $incrementing = false;
    protected $fillable = ['transaction_id', 'note'];
    protected $hidden = ['transaction_id', 'created_at', 'updated_at', 'deleted_at'];
    protected $attributes = [
        'note' => '',
    ];

    // Relationships
}
