<?php

namespace App\Observers;

use Laravel\Passport\Token;
use App\Exceptions\InvalidScopeException;

class TokenObserver
{
    public function creating(Token $token): void
    {
        $scopes = array_intersect($token->scopes, $token->client->allowed_scopes);

        if (sizeof($scopes) < sizeof($token->scopes)) {
            throw new InvalidScopeException($token->client_id, $token->scopes);
        }

        $token->scopes = $scopes;
    }
}
