<?php

namespace App\Models\Passport;

use Laravel\Passport\Client as LaravelPassportClient;

class Client extends LaravelPassportClient
{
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
}
