<?php

declare(strict_types=1);

namespace Padosoft\LaravelAiFinOpsAdmin\Tests;

use Composer\InstalledVersions;
use Orchestra\Testbench\TestCase as Orchestra;
use Padosoft\LaravelAiFinOps\LaravelAiFinOpsServiceProvider;
use Padosoft\LaravelAiFinOpsAdmin\LaravelAiFinOpsAdminServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelAiFinOpsServiceProvider::class,
            LaravelAiFinOpsAdminServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        // Ephemeral, per-run app key — never committed (no Laravel APP_KEY pattern in the repo).
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));

        // The admin shell route only renders a view; drop the `web`/`auth` group (not
        // registered in the package test context) so the smoke test can reach it.
        $app['config']->set('ai-finops-admin.route.middleware', []);

        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        // Hit the core API from package tests without a logged-in host user.
        $app['config']->set('ai-finops.routes.auth_middleware', []);
        $app['config']->set('ai-finops.routes.middleware', []);

        // Keep pricing hermetic: never download LiteLLM / OpenRouter during tests.
        $app['config']->set('ai-finops.pricing.litellm.enabled', false);
        $app['config']->set('ai-finops.pricing.openrouter.enabled', false);
    }

    protected function coreVersion(): string
    {
        return InstalledVersions::getPrettyVersion('padosoft/laravel-ai-finops') ?? '0.0.0';
    }

    protected function coreMajor(): int
    {
        return (int) explode('.', ltrim($this->coreVersion(), 'v'))[0];
    }
}
