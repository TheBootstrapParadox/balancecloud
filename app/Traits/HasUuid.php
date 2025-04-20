<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// This is going to replace the HasVersion4Uuids trait
// use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
trait HasUuid
{
    public static function boot(): void
    {
        parent::boot();
        static::creating(function ($instance) {
            $uuid = Str::uuid();
            $instance->id = $uuid->toString();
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
    public function getIncrementing(): bool
    {
        return false;
    }
    // public function getKeyType(): string
    // {
    //     return 'string';
    // }
}
