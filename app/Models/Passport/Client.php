<?php

namespace App\Models\Passport;

use Database\Factories\Passport\ClientFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Passport\Client as LaravelPassportClient;

class Client extends LaravelPassportClient
{
    use HasFactory;

    public function __construct(array $attributes = [])
    {
        $this->mergeCasts([
            'allowed_scopes' => 'array',
        ]);
        parent::__construct($attributes);
    }

    public function getAllowedScopes(): array | string
    {
        return $this->allowed_scopes ?: [];
    }

    protected static function newFactory(): Factory
    {
        return ClientFactory::new();
    }
}
