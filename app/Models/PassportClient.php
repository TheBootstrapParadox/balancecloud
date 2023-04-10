<?php

namespace App\Models;

use Laravel\Passport\Client as LaravelPassportClient;

class PassportClient extends LaravelPassportClient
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
