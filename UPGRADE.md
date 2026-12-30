# Upgrade guide

## From 1.5.x to 1.6.0

1.6.0 is a **minor** release. The admin stays compatible with core **1.7.x** and adds core **2.0.x**.

```bash
composer require padosoft/laravel-ai-finops-admin:^1.6
```

### Stay on core 1.7

No further action. `POST pricing/sync` still completes inline; the Pricing screen still reports **Pricing synced**.

### Move the host to core 2.0

Follow the core [UPGRADE.md](https://github.com/padosoft/laravel-ai-finops/blob/v2.0.1/UPGRADE.md):

1. `composer require padosoft/laravel-ai-finops:^2.0 laravel/ai:^1.6`
2. Run the two new migrations (`key_source` + spend counters).
3. Run the scheduler and `php artisan ai-finops:sync-prices` once after deploy. Price feeds are no longer downloaded inside a request.
4. Publish admin assets again if you serve the built SPA from `public/vendor`.

On 2.0 the Pricing **Sync all** button queues `SyncPricesJob` (`202`). The toast says **Pricing sync queued** and shows the currently cached model count; refresh status after the job finishes.

PHP `^8.3` and Laravel 12|13 are unchanged. Core 2.0 also gates CI on PHP 8.5.

### Routing

Core 2.0.1 still exposes advisory `RoutingEngine::recommend()`. It does not execute the call and does not fail over to another provider. The admin Routing screen labels that contract (`no_implicit_fallback`). A runtime cross-provider router is an ADR 0003 follow-up, not part of FinOps 2.0.1.
