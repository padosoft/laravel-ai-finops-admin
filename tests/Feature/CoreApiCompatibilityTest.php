<?php

declare(strict_types=1);

namespace Padosoft\LaravelAiFinOpsAdmin\Tests\Feature;

use Composer\Semver\Semver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Padosoft\LaravelAiFinOps\Jobs\SyncPricesJob;
use Padosoft\LaravelAiFinOps\Models\UsageRecord;
use Padosoft\LaravelAiFinOpsAdmin\Tests\TestCase;

/**
 * Hits the real core HTTP API the SPA consumes. Dual-compatible with FinOps 1.7
 * and 2.0: the public surface is the same, except POST pricing/sync which 2.0
 * queues (202 + queued) instead of downloading inline (200 + synced).
 */
class CoreApiCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_installed_core_satisfies_the_admin_constraint(): void
    {
        $this->assertTrue(
            Semver::satisfies($this->coreVersion(), '^1.7 || ^2.0'),
        );
        $this->assertContains($this->coreMajor(), [1, 2]);
    }

    public function test_health_and_settings_snapshots_are_readable(): void
    {
        $this->getJson('/api/ai-finops/health')
            ->assertOk()
            ->assertJsonPath('package', 'padosoft/laravel-ai-finops');

        $this->getJson('/api/ai-finops/settings')
            ->assertOk()
            ->assertJsonStructure(['enabled', 'metering', 'enforcement', 'currency' => ['base', 'display']]);
    }

    public function test_pricing_sync_matches_the_installed_core_contract(): void
    {
        if ($this->coreMajor() >= 2) {
            Bus::fake();
        }

        $response = $this->postJson('/api/ai-finops/pricing/sync');

        if ($this->coreMajor() >= 2) {
            $response->assertStatus(202)
                ->assertJsonPath('queued', true)
                ->assertJsonStructure(['queued', 'models', 'synced_at']);
            $this->assertFalse($response->json('synced') === true);
            Bus::assertDispatched(SyncPricesJob::class);

            return;
        }

        $response->assertOk()
            ->assertJsonStructure(['synced', 'models', 'synced_at']);
    }

    public function test_usage_ledger_exposes_attribution_fields(): void
    {
        $row = [
            'trace_id' => 'trace-compat',
            'provider' => 'openai',
            'model' => 'gpt-5.1',
            'status' => 'recorded',
            'tokens_input' => 10,
            'tokens_output' => 4,
            'cost_total' => 0.001,
            'currency' => 'USD',
            'user_id' => '42',
        ];

        if ($this->coreMajor() >= 2) {
            $row['key_source'] = 'platform';
        }

        UsageRecord::query()->create($row);

        $payload = $this->getJson('/api/ai-finops/usage')
            ->assertOk()
            ->json('data.0');

        $this->assertSame('42', (string) $payload['user_id']);

        if ($this->coreMajor() >= 2) {
            $this->assertSame('platform', $payload['key_source']);
        }
    }

    public function test_routing_simulate_stays_advisory(): void
    {
        $this->postJson('/api/ai-finops/routing/simulate', [
            'candidates' => ['gpt-5.1', 'gpt-5.1-mini'],
        ])
            ->assertOk()
            ->assertJsonStructure(['recommended', 'min_quality', 'candidates']);
    }
}
