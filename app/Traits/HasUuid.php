<?php

namespace App\Traits;

use Webpatser\Uuid\Uuid;
use Illuminate\Support\Facades\Log;

trait HasUuid
{
    public static function boot()
    {
        parent::boot();
        static::creating(function ($instance) {
            $instance->id = Uuid::generate()->string;
        });

        static::saving(function ($instance) {
            $originalUuid = $instance->getOriginal('id');

           if (!empty($originalUuid)) {
                if ($originalUuid !== $instance->id) {
                    $instance->id = $originalUuid;
                    Log::warning('Attempt to change existing UUID blocked');
                }
            } 
        });
    }
}
