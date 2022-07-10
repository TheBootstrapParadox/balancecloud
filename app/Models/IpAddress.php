<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpAddress extends Model
{
    protected $fillable = [
        'ip',
        'hostname',
    ];

    public function logs() {
        return $this->belongsTo(IpLog::class);
    }
}
