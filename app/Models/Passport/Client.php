<?php

namespace App\Models\Passport;

use Database\Factories\Passport\ClientFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Passport\Client as LaravelPassportClient;

class Client extends LaravelPassportClient
{
    use HasFactory;

    /**
     * Scopes a client may receive only when it lists them in allowed_scopes (BAL-41).
     * `*` passes every scope check, so it is restricted like `dashboard`.
     */
    public const RESTRICTED_SCOPES = ['dashboard', '*'];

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

    /**
     * A restricted scope needs an explicit entry in allowed_scopes. Any other scope is
     * allowed when the client lists no scopes, or when it lists this one.
     */
    public function allowsScope(string $scope): bool
    {
        $allowed = $this->getAllowedScopes();

        if (in_array($scope, self::RESTRICTED_SCOPES, true)) {
            return in_array($scope, $allowed, true);
        }

        return ! $allowed || in_array($scope, $allowed, true);
    }

    /**
     * Passport asks this when it finalises the scopes of a token (ScopeRepository), so
     * /oauth/token applies the same rule as /auth/login.
     */
    public function hasScope(string $scope): bool
    {
        // The personal access client mints the tokens that /auth/login issues. /auth/login has
        // already checked the scopes against the client that asked, so this client keeps Passport's default.
        if ($this->personal_access_client) {
            return true;
        }

        return $this->allowsScope($scope);
    }

    protected static function newFactory(): Factory
    {
        return ClientFactory::new();
    }
}
