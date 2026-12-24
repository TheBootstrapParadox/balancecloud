<?php

namespace Tests\Feature\Auth;

use Database\Seeders\DashboardClientSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class DashboardClientSeederTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function it_stores_a_hash_of_the_configured_secret()
    {
        $secret = Str::random(40);
        config(['services.dashboard_client.secret' => $secret]);

        (new DashboardClientSeeder())->run();

        $row = DB::table('oauth_clients')->where('name', 'Dashboard Client')->first();
        $this->assertNotNull($row);
        $this->assertNotSame($secret, $row->secret);
        $this->assertTrue(Hash::check($secret, $row->secret));
    }

    #[Test]
    public function it_refuses_to_seed_without_a_configured_secret()
    {
        config(['services.dashboard_client.secret' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('DASHBOARD_CLIENT_SECRET');

        (new DashboardClientSeeder())->run();
    }
}
