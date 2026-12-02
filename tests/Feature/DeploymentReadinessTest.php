<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DeploymentReadinessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_the_container_entrypoint_migrates_before_serving_requests(): void
    {
        $entrypoint = file_get_contents(base_path('entrypoint.sh'));
        $dockerfile = file_get_contents(base_path('Dockerfile.vercel'));

        $this->assertStringContainsString('migrate --force --isolated', $entrypoint);
        $this->assertStringContainsString('exec frankenphp run', $entrypoint);
        $this->assertStringContainsString('entrypoint.sh', $dockerfile);
        $this->assertStringNotContainsString(
            'CMD ["frankenphp"',
            $dockerfile,
            'The image must start through the entrypoint so migrations run on deploy.',
        );
    }

    public function test_the_container_entrypoint_uses_unix_line_endings(): void
    {
        $this->assertStringNotContainsString(
            "\r",
            file_get_contents(base_path('entrypoint.sh')),
            'A carriage return makes the shebang unusable and the container will not start.',
        );
    }

    public function test_deployment_check_rejects_non_production_configuration(): void
    {
        $this->artisan('app:deployment-check')
            ->expectsOutputToContain('Deployment readiness checks failed')
            ->assertFailed();
    }

    public function test_deployment_check_accepts_production_configuration(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config()->set([
            'app.debug' => false,
            'app.url' => 'https://trees.nvsu.edu.ph',
            'mail.default' => 'smtp',
            'queue.default' => 'database',
            'cache.default' => 'database',
            'session.driver' => 'database',
        ]);

        $this->artisan('app:deployment-check')
            ->expectsOutputToContain('All application-level deployment checks passed')
            ->assertSuccessful();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function instanceLocalStoreProvider(): array
    {
        return [
            'file cache' => ['cache.default', 'file'],
            'array cache' => ['cache.default', 'array'],
            'file session' => ['session.driver', 'file'],
            'array session' => ['session.driver', 'array'],
        ];
    }

    #[DataProvider('instanceLocalStoreProvider')]
    public function test_deployment_check_rejects_instance_local_cache_and_session_stores(string $key, string $driver): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config()->set([
            'app.debug' => false,
            'app.url' => 'https://trees.nvsu.edu.ph',
            'mail.default' => 'smtp',
            'queue.default' => 'database',
            'cache.default' => 'database',
            'session.driver' => 'database',
            $key => $driver,
        ]);

        $this->artisan('app:deployment-check')
            ->expectsOutputToContain('Deployment readiness checks failed')
            ->assertFailed();
    }
}
