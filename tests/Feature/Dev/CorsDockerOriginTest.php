<?php

namespace Tests\Feature\Dev;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-34: the API accepts the web app at the port docker-compose.yml publishes.
 */
class CorsDockerOriginTest extends TestCase
{
    #[Test]
    public function the_cors_list_allows_the_web_app_published_by_docker_compose()
    {
        $response = $this->call(
            'OPTIONS',
            '/api/v1/me',
            [],
            [],
            [],
            [
                'HTTP_ORIGIN' => 'http://localhost:9200',
                'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
            ],
        );

        $this->assertSame('http://localhost:9200', $response->headers->get('Access-Control-Allow-Origin'));
    }
}
