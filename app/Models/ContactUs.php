<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasUuids;

    protected $table = 'contact_us';

    protected $visible = [
        'name', 'email', 'subject', 'message'
    ];

    protected $fillable = [
        'name', 'user_id', 'email', 'subject', 'message', 'meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function getMetadataAttribute()
    {
        // This is to handle the differences between prod and dev
        // where dev properly casts our data but prod does not
        if (is_string($this->meta)) {
            return json_decode($this->meta, true);
        } else {
            return $this->meta;
        }
    }
}
