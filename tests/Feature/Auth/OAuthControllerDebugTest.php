<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;
use App\Models\User;
use App\Models\Passport\Client;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;

class OAuthControllerDebugTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function it_can_debug_auth_endpoint()
    {
        // Create a test user
        $user = User::factory()->create([
            'username' => 'debuguser',
            'email' => 'debug@example.com',
            'password' => Hash::make('debugpassword'),
        ]);

        $passwordSecret = Str::random(40);

        // Create OAuth clients
        $passwordClient = Client::factory()->create([
            'name' => 'Debug Password Grant Client',
            'secret' => $passwordSecret,
            'provider' => 'users',
            'redirect' => 'http://localhost',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);

        $personalAccessClient = Client::factory()->create([
            'name' => 'Debug Personal Access Client',
            'secret' => Str::random(40),
            'provider' => null,
            'redirect' => 'http://localhost',
            'personal_access_client' => true,
            'password_client' => false,
            'revoked' => false,
        ]);


        $response = $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'debuguser',
            'password' => 'debugpassword',
            'client_id' => $passwordClient->id,
            'client_secret' => $passwordSecret,
        ]);

        // Debug output (the body is not printed: it holds access tokens)
        echo "\nResponse Status: " . $response->getStatusCode();
        echo "\nPasswordClient ID: " . $passwordClient->id;
        echo "\nPersonalAccessClient ID: " . $personalAccessClient->id;

        $this->assertTrue(true); // Always pass to see debug output
    }
}
