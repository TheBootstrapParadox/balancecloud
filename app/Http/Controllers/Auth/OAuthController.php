<?php

namespace App\Http\Controllers\Auth;

use App\Auth\LoginThrottle;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Passport\Client;
use Laravel\Passport\Passport;

class OAuthController extends Controller
{
    /**
     * Handle authentication and create JWT tokens with cookies
     */
    public function token(Request $request)
    {
        // This route has no forgery token (BAL-48). A cross-site page cannot send JSON without
        // a CORS preflight, so anything a plain form could post is refused (login CSRF).
        $mediaType = strtolower(trim(explode(';', (string) $request->header('Content-Type'))[0]));
        if ($mediaType !== 'application/json') {
            return response()->json([
                'error' => 'unsupported_media_type',
                'error_description' => 'Send the sign-in request as application/json.',
            ], 415);
        }

        try {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
                'grant_type' => 'required|string',
                'client_id' => 'required', // Allow string or integer
                'client_secret' => 'nullable|string',
            ]);

            // Verify the client. A public client (no stored secret) needs none, as in Passport.
            $client = Client::where('id', $request->client_id)->first();
            if (!$client || $client->revoked || !$client->password_client || $client->personal_access_client
                || !$this->clientSecretMatches($client, $request->client_secret)) {
                return response()->json([
                    'error' => 'invalid_client',
                    'error_description' => 'Client authentication failed'
                ], 401);
            }

            if ($request->grant_type === 'password') {
                // Find user by username/email
                $user = User::where('username', $request->username)
                           ->orWhere('email', $request->username)
                           ->first();

                $attempt = LoginThrottle::start($request, $request->username);
                if ($attempt->refused()) {
                    return LoginThrottle::tooManyResponse($attempt->retryAfter());
                }

                if (!$user || !Hash::check($request->password, $user->password)) {
                    return response()->json([
                        'error' => 'invalid_credentials',
                        'error_description' => 'The user credentials were incorrect.'
                    ], 401);
                }

                $attempt->succeeded();

                // Get requested scopes from the request
                $requestedScopes = $request->input('scope', []);
                if (is_string($requestedScopes)) {
                    $requestedScopes = explode(' ', $requestedScopes);
                }
                $requestedScopes = array_values(array_filter($requestedScopes));

                // A scope must exist, and the client must be allowed it (see Client::allowsScope).
                $knownScopes = collect(Passport::scopes())->pluck('id')->all();
                foreach ($requestedScopes as $scope) {
                    if (! in_array($scope, $knownScopes, true) || ! $client->allowsScope($scope)) {
                        return response()->json([
                            'error' => 'invalid_scope',
                            'error_description' => 'The requested scope is not allowed for this client.'
                        ], 400);
                    }
                }

                // Create access token with requested scopes
                $tokenResult = $user->createToken('Personal Access Token', $requestedScopes);
                $token = $tokenResult->token;

                // Set expiration (default to 1 hour if not configured)
                $expiresIn = config('auth.token_expirations.access_token', 60) * 60; // convert minutes to seconds
                $token->expires_at = now()->addSeconds($expiresIn);
                $token->save();

                $tokenData = [
                    'token_type' => 'Bearer',
                    'expires_in' => $expiresIn,
                    'access_token' => $tokenResult->accessToken,
                ];

                // Create the response
                $apiResponse = response()->json($tokenData);

                $apiResponse->withCookie(Cookie::make(
                    'jwt_token',
                    $tokenResult->accessToken,
                    $expiresIn / 60,
                    '/',
                    null,
                    request()->isSecure(),
                    true,
                    false,
                    'Strict',
                ));

                return $apiResponse;

            } else {
                return response()->json([
                    'error' => 'unsupported_grant_type',
                    'error_description' => 'The authorization grant type is not supported'
                ], 400);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'invalid_request',
                'error_description' => 'The request is missing required parameters'
            ], 400);
        } catch (\Exception $exception) {
            report($exception);

            return response()->json([
                'error' => 'server_error',
                'error_description' => 'An unexpected error occurred.'
            ], 500);
        }
    }

    /**
     * A client with a stored secret must send it; a public client has no secret to check.
     */
    private function clientSecretMatches(Client $client, ?string $secret): bool
    {
        if (! $client->secret) {
            return true;
        }

        return $secret !== null && Hash::check($secret, $client->secret);
    }

    /**
     * Sign out: revoke the token that made this request, with its refresh token,
     * and clear the JWT cookie.
     *
     * The token is taken from the Bearer header or the jwt_token cookie, never from
     * the path. The {token} segment is kept so the existing clients keep working, but
     * it does not choose which token is revoked.
     */
    public function revokeToken(Request $request, $tokenId = null)
    {
        $user = Auth::guard('api')->user();
        $current = $user?->token();

        if (! $current || ! $current->oauth_access_token_id) {
            // The cookie's token is already invalid. Expire the cookie anyway so the browser stops sending it.
            return response()->json(['message' => 'Unauthenticated.'], 401)
                ->withCookie(Cookie::forget('jwt_token'));
        }

        $current->revoke();
        Passport::refreshToken()->newQuery()
            ->where('access_token_id', $current->oauth_access_token_id)
            ->update(['revoked' => true]);

        $apiResponse = response()->json(['message' => 'Token revoked successfully']);
        $apiResponse->withCookie(Cookie::forget('jwt_token'));

        return $apiResponse;
    }
}
