<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-32: every API path the admin bundle requests must be a registered route.
 * Reads the paths from the Vue sources, fills template values with a sample id,
 * and checks that the router matches each one for its HTTP method.
 */
class AdminClientRoutesTest extends TestCase
{
    private const BASE = '/api/admin/v1/';

    #[Test]
    public function every_admin_client_request_matches_a_registered_route()
    {
        $calls = $this->adminClientCalls();

        $this->assertNotEmpty($calls, 'Found no admin API calls to check');

        $missing = [];
        foreach ($calls as [$method, $path, $file]) {
            if (! $this->routeMatches($method, $path)) {
                $missing[] = "$method $path ($file)";
            }
        }

        $this->assertSame([], $missing, "Admin client calls with no matching route:\n".implode("\n", $missing));
    }

    /** @return array<int, array{0: string, 1: string, 2: string}> */
    private function adminClientCalls(): array
    {
        $calls = [];
        $root = resource_path('js/admin');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root));

        foreach ($files as $file) {
            if (! in_array($file->getExtension(), ['vue', 'js'], true)) {
                continue;
            }

            $source = file_get_contents($file->getPathname());
            // Only live calls: skip lines that are commented out.
            $source = preg_replace('#^\s*//.*$#m', '', $source);

            preg_match_all(
                '/api\.(get|put|patch|post|delete)\(\s*[`\'"]([^`\'"]+)[`\'"]/',
                $source,
                $matches,
                PREG_SET_ORDER,
            );

            foreach ($matches as $match) {
                $path = preg_replace('/\$\{[^}]*\}/', '1', $match[2]);
                $path = explode('?', $path)[0];
                $calls[] = [strtoupper($match[1]), ltrim($path, '/'), str_replace(base_path().'/', '', $file->getPathname())];
            }
        }

        return $calls;
    }

    private function routeMatches(string $method, string $path): bool
    {
        $request = Request::create(self::BASE.$path, $method);

        try {
            app('router')->getRoutes()->match($request);

            return true;
        } catch (HttpException) {
            return false;
        }
    }
}
