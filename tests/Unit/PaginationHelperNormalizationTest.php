<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Helpers\PaginationHelper;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithFaker;

class PaginationHelperNormalizationTest extends TestCase
{
    use WithFaker;

    /** @test */
    public function it_uses_size_parameter_instead_of_per_page()
    {
        // Test that the helper correctly extracts 'size' parameter
        $request = Request::create('/test', 'GET', ['size' => 20]);
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);
        
        $result = $method->invoke(null, $request, [
            'size' => 15, 
            'allow_size_override' => true
        ]);
        
        $this->assertEquals(20, $result);
    }

    /** @test */
    public function it_ignores_per_page_parameter_and_uses_size()
    {
        // Test that 'per_page' parameter is ignored in favor of 'size'
        $request = Request::create('/test', 'GET', [
            'per_page' => 25,  // This should be ignored
            'size' => 10       // This should be used
        ]);
        
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);
        
        $result = $method->invoke(null, $request, [
            'size' => 15, 
            'allow_size_override' => true
        ]);
        
        $this->assertEquals(10, $result); // Should use 'size', not 'per_page'
    }

    /** @test */
    public function it_has_updated_constants_using_size_terminology()
    {
        // Verify all constants use 'SIZE' terminology instead of 'PER_PAGE'
        $this->assertTrue(defined('App\Helpers\PaginationHelper::DEFAULT_SIZE'));
        $this->assertTrue(defined('App\Helpers\PaginationHelper::MAX_SIZE'));
        $this->assertTrue(defined('App\Helpers\PaginationHelper::ALLOWED_SIZES'));
        
        // Verify old constants don't exist
        $this->assertFalse(defined('App\Helpers\PaginationHelper::DEFAULT_PER_PAGE'));
        $this->assertFalse(defined('App\Helpers\PaginationHelper::MAX_PER_PAGE'));
        $this->assertFalse(defined('App\Helpers\PaginationHelper::ALLOWED_PER_PAGE'));
    }

    /** @test */
    public function it_validates_size_values_correctly()
    {
        $request = Request::create('/test', 'GET', ['size' => 25]);
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);
        
        // Test valid size
        $result = $method->invoke(null, $request, [
            'size' => 15, 
            'allow_size_override' => true
        ]);
        $this->assertEquals(25, $result);
        
        // Test invalid size (should fall back to default)
        $request = Request::create('/test', 'GET', ['size' => 13]); // Not in allowed list
        $result = $method->invoke(null, $request, [
            'size' => 15, 
            'allow_size_override' => true
        ]);
        $this->assertEquals(15, $result); // Should use default
    }

    /** @test */
    public function it_provides_size_options_in_pagination_response()
    {
        // Create a mock paginator to test response structure
        $mockPaginator = new \Illuminate\Pagination\LengthAwarePaginator(
            collect([]), // empty data
            0, // total
            15, // per page
            1 // current page
        );
        
        $request = Request::create('/test');
        $response = PaginationHelper::buildPaginationResponse($mockPaginator, $request);
        
        // Verify response contains 'size_options' instead of 'per_page_options'
        $this->assertArrayHasKey('meta', $response);
        $this->assertArrayHasKey('size_options', $response['meta']);
        $this->assertArrayNotHasKey('per_page_options', $response['meta']);
        $this->assertEquals(PaginationHelper::ALLOWED_SIZES, $response['meta']['size_options']);
    }

    /** @test */
    public function it_uses_size_in_pagination_options()
    {
        // Test that pagination methods use 'size' option instead of 'per_page'
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);
        
        // Test with size option
        $request = Request::create('/test');
        $result = $method->invoke(null, $request, [
            'size' => 30,
            'allow_size_override' => false
        ]);
        
        $this->assertEquals(30, $result);
    }

    /** @test */
    public function it_falls_back_to_default_size_when_invalid()
    {
        $request = Request::create('/test', 'GET', ['size' => 999]); // Invalid size
        $reflection = new \ReflectionClass(PaginationHelper::class);
        $method = $reflection->getMethod('getSizeFromRequest');
        $method->setAccessible(true);
        
        $result = $method->invoke(null, $request, [
            'size' => PaginationHelper::DEFAULT_SIZE,
            'allow_size_override' => true
        ]);
        
        $this->assertEquals(PaginationHelper::DEFAULT_SIZE, $result);
    }
}
