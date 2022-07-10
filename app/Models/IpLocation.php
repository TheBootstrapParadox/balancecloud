<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpLocation extends Model
{
    protected $fillable = [
        'ip_id',
        'ip_geolocation_id',
        'hostname',
        'is_proxy',
        'is_crawler',
        'crawler_name',
        'crawler_type',
        'is_tor',
        'threat_level',
        'threat_types',
    ];

    public function ip() {
        return $this->hasOne(IpAddress::class);
    }

    public function geolocation() {
        return $this->hasOne(IpGeolocation::class);
    }
}
