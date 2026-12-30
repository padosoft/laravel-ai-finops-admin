# Upgrade guide

## From 1.5.x to 1.6.0

1.6.0 is a **minor** release. The admin stays compatible with core **1.7.x** and adds core **2.0.x**.

```bash
composer require padosoft/laravel-ai-finops-admin:^1.6
php artisan vendor:publish --tag=ai-finops-admin-assets --force
```

Republish the built SPA on **every** upgrade, including hosts that stay on core **1.7**. Then confirm
`public/vendor/ai-finops-admin` matches the new package assets (manifest + hashed JS/CSS). A stale
copy of that directory keeps serving the previous UI.

### Access control

Restrict **both** of these to platform administrators:

- `ai-finops-admin.route.middleware` (admin SPA, default `['web','auth']`)
- `ai-finops.routes.auth_middleware` (core API, default `['auth']`)

The core HTTP API does **not** isolate tenants. `UsageController` and the other privileged endpoints
return ledger rows for every tenant. With only the default `auth` middleware, any authenticated user
can read every tenant's usage, budgets and settings.

### Stay on core 1.7

`POST pricing/sync` still completes inline; the Pricing screen still reports **Pricing synced**.
Republish assets as above.

### Move the host to core 2.0

Follow the core [UPGRADE.md](https://github.com/padosoft/laravel-ai-finops/blob/v2.0.1/UPGRADE.md):

1. `composer require padosoft/laravel-ai-finops:^2.0 laravel/ai:^1.6`
2. Run the two new migrations (`key_source` + spend counters).
3. Run the scheduler and `php artisan ai-finops:sync-prices` once after deploy. Price feeds are no longer downloaded inside a request.
4. If the queue driver is **not** `sync`, run a queue worker. `POST pricing/sync` dispatches `SyncPricesJob`.
5. Republish admin assets with `--force` and update `public/vendor/ai-finops-admin`.

On 2.0, `POST pricing/sync` changes from **200** `{synced, models, synced_at}` to **202** `{queued, models, synced_at}` for external clients. The Pricing **Sync all** button queues the job; the toast says **Pricing sync queued** and shows the currently cached model count. The Pricing page updates only after you **reload** it (the SPA does not poll the job).

PHP `^8.3` and Laravel 12|13 are unchanged. Core 2.0 also gates CI on PHP 8.5.

### Routing

Core 2.0.1 still exposes advisory `RoutingEngine::recommend()`. FinOps does not execute the call and
does not control failover; `laravel/ai` may fail over on its own. The admin Routing screen labels
that contract. A runtime cross-provider router is an ADR 0003 follow-up, not part of FinOps 2.0.1.
