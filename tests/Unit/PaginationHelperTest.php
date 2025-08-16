<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\PaginationHelper;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;

class PaginationHelperTest extends TestCase
{
    use WithFaker;

    #[Test]
    public function it_extracts_size_from_request_correctly()
    {
        // Test default size
        $request = Request::create('/test');
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);

        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true]);
        $this->assertEquals(15, $result);

        // Test valid size values
        $request = Request::create('/test', 'GET', ['size' => 10]);
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true]);
        $this->assertEquals(10, $result);

        $request = Request::create('/test', 'GET', ['size' => 5]);
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true]);
        $this->assertEquals(5, $result);

        $request = Request::create('/test', 'GET', ['size' => 50]);
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true]);
        $this->assertEquals(50, $result);

        // Test invalid size values (should use default)
        $request = Request::create('/test', 'GET', ['size' => 7]); // Not in allowed list
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true]);
        $this->assertEquals(15, $result);

        $request = Request::create('/test', 'GET', ['size' => 200]); // Too large
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => true, 'max_size' => 100]);
        $this->assertEquals(15, $result);

        // Test when override is disabled
        $request = Request::create('/test', 'GET', ['size' => 10]);
        $result = $method->invoke(null, $request, ['size' => 15, 'allow_size_override' => false]);
        $this->assertEquals(15, $result); // Should ignore the request parameter
    }

    /** @test */
    public function it_validates_allowed_size_values()
    {
        $allowedValues = PaginationHelper::ALLOWED_SIZES;

        $this->assertContains(5, $allowedValues);
        $this->assertContains(10, $allowedValues);
        $this->assertContains(15, $allowedValues);
        $this->assertContains(20, $allowedValues);
        $this->assertContains(25, $allowedValues);
        $this->assertContains(50, $allowedValues);
        $this->assertContains(100, $allowedValues);

        // These should not be in allowed values
        $this->assertNotContains(7, $allowedValues);
        $this->assertNotContains(30, $allowedValues);
        $this->assertNotContains(200, $allowedValues);
    }

    /** @test */
    public function it_has_correct_default_constants()
    {
        $this->assertEquals(15, PaginationHelper::DEFAULT_SIZE);
        $this->assertEquals(100, PaginationHelper::MAX_SIZE);
        $this->assertIsArray(PaginationHelper::ALLOWED_SIZES);
    }
}
