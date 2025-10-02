<?php

namespace Database\Factories\Passport;

use App\Models\Passport\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company . ' Client',
            'secret' => Str::random(40),
            'provider' => 'users',
            'redirect' => $this->faker->url,
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
        ];
    }

    public function personalAccess(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'Personal Access Client',
                'personal_access_client' => true,
                'password_client' => false,
                'provider' => null,
            ];
        });
    }

    public function password(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => 'Password Grant Client',
                'personal_access_client' => false,
                'password_client' => true,
                'provider' => 'users',
            ];
        });
    }
}
