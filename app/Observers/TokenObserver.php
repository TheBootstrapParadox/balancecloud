<?php

namespace App\Observers;

use App\Models\Passport\Token;
use App\Exceptions\InvalidScopeException;

class TokenObserver
{
    public function creating(Token $token): void
    {
        // Get allowed scopes, defaulting to an empty array if null
        $allowedScopes = $token->client->allowed_scopes ?? [];

        // If no allowed scopes are defined, allow all scopes
        if (empty($allowedScopes)) {
            return;
        }

        // Ensure token scopes is an array
        $tokenScopes = is_array($token->scopes) ? $token->scopes : [];

        $scopes = array_intersect($tokenScopes, $allowedScopes);

        if (count($scopes) < count($tokenScopes)) {
            throw new InvalidScopeException($token->client_id, $tokenScopes);
        }
    }
}
