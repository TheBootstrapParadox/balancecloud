<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

// This is going to replace the HasUuids trait
// use Illuminate\Database\Eloquent\Concerns\HasUuids;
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

    // Keys are UUID strings. An integer key type makes Eloquent read them with
    // whereIntegerInRaw, which casts them to numbers before the query runs.
    public function getKeyType(): string
    {
        return 'string';
    }
}
