<?php

namespace Tests\Feature\Dev;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-35: the dev server keeps the environment that docker-compose.yml sets.
 */
class DockerDevServerEnvTest extends TestCase
{
    #[Test]
    public function the_dev_server_keeps_the_environment_that_docker_compose_sets()
    {
        $dockerfile = file_get_contents(base_path('Dockerfile.dev'));

        // Without --no-reload, artisan serve blanks every variable it does not pass through,
        // so DB_HOST from docker-compose.yml never reaches the app.
        $this->assertMatchesRegularExpression(
            '/CMD \[.*"serve".*"--no-reload".*\]/',
            $dockerfile,
        );
    }
}
