<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Laravel\Passport\Client;

class OAuthController extends Controller
{
    /**
     * Handle authentication and create JWT tokens with cookies
     */
    public function token(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
                'grant_type' => 'required|string',
                'client_id' => 'required', // Allow string or integer
                'client_secret' => 'required|string',
            ]);

            // Verify client credentials
            $client = Client::where('id', $request->client_id)->first();
            if (!$client || $client->secret !== $request->client_secret) {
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

                if (!$user || !Hash::check($request->password, $user->password)) {
                    return response()->json([
                        'error' => 'invalid_credentials',
                        'error_description' => 'The user credentials were incorrect.'
                    ], 401);
                }

                // Create access token
                $tokenResult = $user->createToken('Personal Access Token');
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

                // Set the JWT token as an httpOnly cookie
                $apiResponse->withCookie(Cookie::make(
                    'jwt_token',                    // name
                    $tokenResult->accessToken,      // value
                    $expiresIn / 60,               // duration in minutes
                    '/',                            // path
                    null,                           // domain (null = current domain)
                    request()->isSecure(),          // secure (HTTPS only in production)
                    true,                           // httpOnly
                    false,                          // raw
                    'Strict'                        // sameSite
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
            return response()->json([
                'error' => 'server_error',
                'error_description' => 'An unexpected error occurred: ' . $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Handle token revocation and clear cookies
     */
    public function revokeToken(Request $request, $tokenId)
    {
        // Get the user's token and revoke it
        $user = $request->user();
        if ($user) {
            $user->tokens()->where('id', $tokenId)->delete();
        }

        // Clear the JWT cookie
        $apiResponse = response()->json(['message' => 'Token revoked successfully']);
        $apiResponse->withCookie(Cookie::forget('jwt_token'));

        return $apiResponse;
    }
}
