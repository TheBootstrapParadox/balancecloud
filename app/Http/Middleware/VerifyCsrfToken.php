<?php

namespace App\Http\Middleware;

/**
 * CSRF check for the web group (BAL-48). It is the cookie-only check from BAL-44, so a request
 * with a Bearer header is not checked: a browser does not attach that header by itself.
 *
 * Laravel accepts a request whose Sec-Fetch-Site is same-origin, or whose session token arrives
 * in _token or the X-CSRF-TOKEN header. Anything else is refused with a 419.
 */
class VerifyCsrfToken extends PreventCookieRequestForgery
{
    /**
     * Indicates whether the XSRF-TOKEN cookie should be set on the response.
     *
     * @var bool
     */
    protected $addHttpCookie = true;

    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * POST auth/login takes the username, password and client in the body and sets the cookie
     * only on success. A forged cross-site request cannot read the answer, and it does not use
     * the victim's cookie, so the check adds nothing here. The admin dashboard, the CLI and the
     * Vue app all send it without a token (BAL-41). Every other web route is checked.
     *
     * @var array
     */
    protected $except = [
        'auth/login',
    ];
}
