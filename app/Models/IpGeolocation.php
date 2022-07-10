<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpGeolocation extends Model
{
    protected $fillable = [
        'zip',
        'city',
        'state',
        'country',
        'geoname_id',
    ];

    public function location() {
        return $this->belongsTo(IpGeolocation::class, 'geolocation_id');
    }
}
