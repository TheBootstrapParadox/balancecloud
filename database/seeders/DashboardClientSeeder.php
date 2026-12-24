<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use RuntimeException;

class DashboardClientSeeder extends Seeder
{
    public function run()
    {
        // The secret comes from DASHBOARD_CLIENT_SECRET, never from source.
        $secret = config('services.dashboard_client.secret');
        if (!$secret) {
            throw new RuntimeException('DASHBOARD_CLIENT_SECRET is not set; the dashboard client cannot be seeded.');
        }

        DB::table('oauth_clients')->insert([
            'name' => 'Dashboard Client',
            'secret' => Hash::make($secret),
            'redirect' => 'https://balancecloud.app/dashboard/',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false
        ]);
    }
}
