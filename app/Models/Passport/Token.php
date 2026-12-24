<?php

namespace App\Models\Passport;

use Laravel\Passport\Token as PassportToken;
use Laravel\Passport\Contracts\ScopeAuthorizable;

// The guard attaches this model to the user, which requires ScopeAuthorizable.
class Token extends PassportToken implements ScopeAuthorizable {
    // Token inherits proper scopes casting from PassportToken
}
