<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;

class UsersControllerTest extends TestCase
{
    use DatabaseTransactions, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user for authentication
        $adminUser = User::factory()->create([
            'email' => 'admin@example.com',
            'username' => 'admin',
            'name' => 'Admin User'
        ]);

        // Authenticate as admin for API tests
        Passport::actingAs($adminUser, ['dashboard', 'users']);
    }

    #[Test]
    public function it_can_list_users_with_default_pagination()
    {
        // Create test users
        User::factory()->count(25)->create();

        $response = $this->getJson('/api/v1/admin/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'username',
                            'name',
                            'email',
                            'created_at'
                        ]
                    ],
                    'current_page',
                    'per_page',
                    'total',
                    'last_page'
                ]);

        // Should return default page size (15 users + 1 admin = 16 total, but 15 per page)
        $this->assertEquals(15, $response->json('per_page'));
        $this->assertEquals(26, $response->json('total')); // 25 test users + 1 admin
    }

    #[Test]
    public function it_can_change_page_size_with_per_page_parameter()
    {
        // Create test users
        User::factory()->count(25)->create();

        $response = $this->getJson('/api/v1/admin/users?per_page=10');

        $response->assertStatus(200);

        // Should return 10 users per page
        $this->assertEquals(10, $response->json('per_page'));
        $this->assertEquals(10, count($response->json('data')));
        $this->assertEquals(26, $response->json('total')); // 25 test users + 1 admin
        $this->assertEquals(3, $response->json('last_page')); // 26 users / 10 per page = 3 pages
    }

    #[Test]
    public function it_can_change_page_size_with_different_values()
    {
        // Create test users
        User::factory()->count(25)->create();

        // Test with 5 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=5');
        $response->assertStatus(200);
        $this->assertEquals(5, $response->json('per_page'));
        $this->assertEquals(5, count($response->json('data')));

        // Test with 20 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=20');
        $response->assertStatus(200);
        $this->assertEquals(20, $response->json('per_page'));
        $this->assertEquals(20, count($response->json('data')));

        // Test with 50 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=50');
        $response->assertStatus(200);
        $this->assertEquals(50, $response->json('per_page'));
        $this->assertEquals(26, count($response->json('data'))); // Only 26 users total
    }

    #[Test]
    public function it_validates_per_page_parameter_with_allowed_values()
    {
        // Create test users
        User::factory()->count(25)->create();

        // Test with allowed value
        $response = $this->getJson('/api/v1/admin/users?per_page=10');
        $response->assertStatus(200);
        $this->assertEquals(10, $response->json('per_page'));

        // Test with invalid value (should fallback to default)
        $response = $this->getJson('/api/v1/admin/users?per_page=7');
        $response->assertStatus(200);
        $this->assertEquals(15, $response->json('per_page')); // Should use default

        // Test with too large value (should use max)
        $response = $this->getJson('/api/v1/admin/users?per_page=200');
        $response->assertStatus(200);
        $this->assertEquals(15, $response->json('per_page')); // Should use default
    }

    #[Test]
    public function it_can_navigate_through_pages_with_custom_page_size()
    {
        // Create test users
        User::factory()->count(25)->create();

        // Test first page with 10 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=10&page=1');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('current_page'));
        $this->assertEquals(10, count($response->json('data')));

        // Test second page with 10 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=10&page=2');
        $response->assertStatus(200);
        $this->assertEquals(2, $response->json('current_page'));
        $this->assertEquals(10, count($response->json('data')));

        // Test last page with 10 per page
        $response = $this->getJson('/api/v1/admin/users?per_page=10&page=3');
        $response->assertStatus(200);
        $this->assertEquals(3, $response->json('current_page'));
        $this->assertEquals(6, count($response->json('data'))); // Only 6 users on last page
    }

    #[Test]
    public function it_can_search_users_with_pagination()
    {
        // Create users with specific names for searching
        User::factory()->create(['name' => 'John Doe', 'username' => 'john']);
        User::factory()->create(['name' => 'Jane Doe', 'username' => 'jane']);
        User::factory()->create(['name' => 'Bob Smith', 'username' => 'bob']);
        User::factory()->count(10)->create(); // Additional users

        // Search for "Doe" with 5 per page
        $response = $this->getJson('/api/v1/admin/users?search=Doe&per_page=5');

        $response->assertStatus(200);
        $this->assertEquals(5, $response->json('per_page'));
        $this->assertEquals(2, $response->json('total')); // Should find 2 "Doe" users
        $this->assertEquals(2, count($response->json('data')));
    }

    #[Test]
    public function it_returns_created_at_field_in_response()
    {
        // Create a test user
        User::factory()->create();

        $response = $this->getJson('/api/v1/admin/users');

        $response->assertStatus(200);

        // Check that created_at is visible in the response
        $users = $response->json('data');
        $this->assertArrayHasKey('created_at', $users[0]);
        $this->assertNotNull($users[0]['created_at']);
    }

    #[Test]
    public function it_can_sort_users_with_pagination()
    {
        // Create users with specific data for sorting
        User::factory()->create(['name' => 'Alice', 'created_at' => now()->subDays(3)]);
        User::factory()->create(['name' => 'Bob', 'created_at' => now()->subDays(2)]);
        User::factory()->create(['name' => 'Charlie', 'created_at' => now()->subDays(1)]);

        // Sort by name ascending with 5 per page
        $response = $this->getJson('/api/v1/admin/users?sort=name&order=asc&per_page=5');

        $response->assertStatus(200);
        $this->assertEquals(5, $response->json('per_page'));

        $users = $response->json('data');
        // Admin user comes first alphabetically, then Alice
        $this->assertEquals('Admin User', $users[0]['name']);
        $this->assertEquals('Alice', $users[1]['name']);
    }
}
