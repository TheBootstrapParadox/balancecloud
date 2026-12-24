<?php

namespace Tests\Feature\Auth;

use Database\Seeders\DashboardClientSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-41: the dashboard client is public (no secret) and may take only the dashboard scope.
 */
class DashboardClientSeederTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function it_seeds_a_public_password_client_limited_to_the_dashboard_scope()
    {
        (new DashboardClientSeeder())->run();

        $row = DB::table('oauth_clients')->where('name', 'Dashboard Client')->first();
        $this->assertNotNull($row);
        $this->assertNull($row->secret);
        $this->assertTrue((bool) $row->password_client);
        $this->assertFalse((bool) $row->personal_access_client);
        $this->assertSame(['dashboard'], json_decode($row->allowed_scopes, true));
    }
}
