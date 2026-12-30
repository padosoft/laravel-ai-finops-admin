# Laravel AI FinOps · Admin Panel

> **The WOW control room for your AI spend.** A dense, Bloomberg-grade React console for
> [`padosoft/laravel-ai-finops`](https://github.com/padosoft/laravel-ai-finops) — dashboards, budgets,
> policies, approvals, cost-aware routing, forecasting, chargeback, alerts and a FinOps copilot.

<p>
  <a href="https://github.com/padosoft/laravel-ai-finops-admin/actions/workflows/ci.yml"><img src="https://github.com/padosoft/laravel-ai-finops-admin/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20" alt="Laravel">
  <img src="https://img.shields.io/badge/laravel--ai--finops-%5E1.7%20%7C%20%5E2.0-6366F1" alt="laravel-ai-finops">
  <img src="https://img.shields.io/badge/React-19-61DAFB" alt="React">
  <img src="https://img.shields.io/badge/Vite-6-646CFF" alt="Vite">
  <img src="https://img.shields.io/badge/Tailwind-v4-38BDF8" alt="Tailwind">
  <img src="https://img.shields.io/badge/license-Apache--2.0-blue" alt="License">
</p>

![AI FinOps admin dashboard](resources/screenshots/dashboard.png)

---

## What you get

A single React SPA mounted at `/admin/ai-finops` that drives **every** `laravel-ai-finops` endpoint —
**no mocks**, all live data over session + CSRF:

- **Dashboard** — KPIs, spend trend, top-models donut, budget burn, anomalies.
- **Usage Explorer** & **Call/Trace** — filterable ledger + per-step cost flame-graph, with a
  **cost-method badge** (actual / computed / estimated / covered), an estimated-tokens marker, the
  provider-billed amount, and a **delegation-grant filter/column** (core ≥ 1.6): paste a `dgr_…` id
  to see everything an IAM-delegated AI agent spent on behalf of its user.
- **Agent Runs** *(new, core ≥ 1.6 on `laravel/ai` ^0.11)* — the **shape** of a run, not just its
  total: every generation step with its own cost share, every tool with the wall time it actually
  took, failures shown as failures (including the seconds a tool burned **before** it threw), and the
  **invocation chain** — which run called this one, through which tool call, and which runs it called
  in turn. Each link is clickable, so a delegated agent is one hop away in either direction.
- **Pricing** — multi-source (LiteLLM ⊕ OpenRouter ⊕ manual) + sync + overrides; manual mask supports
  per-1M / EUR and **fal.ai media units** (per second/image/megapixel + unit rate). On core **2.0**,
  **Sync all** queues the feed download (`202`) instead of fetching inside the request.
- **Diagnostics** — health + cost estimator, including **estimate-from-prompt** (server estimates tokens).
- **Budgets · Policies · Approvals · Chargeback · Alerts** — full governance, CRUD + workflows.
- **Forecast · Cost-aware Routing · What-if · Price Watcher · Credit Pools** — the intelligence layer.
  Routing stays **advisory**: it recommends the cheapest candidate that clears a quality bar. FinOps
  does not execute or control failover; `laravel/ai` may.
- **FinOps Copilot · CO₂/ESG · Settings · Diagnostics**.

Dark/light themes, command-ready shell, accessible tables/drawers, dense data-first layout.

---

## Quick start

```bash
# 1. Install the core (if not already) and this admin panel
composer require padosoft/laravel-ai-finops:^2.0   # or ^1.7 if you are still on the 1.x line
composer require padosoft/laravel-ai-finops-admin

# 2. Publish the built admin assets
php artisan vendor:publish --tag=ai-finops-admin-assets --force

# 3. (optional) publish config to change the route prefix / api base
php artisan vendor:publish --tag=ai-finops-admin-config
```

Open **`/admin/ai-finops`**. The panel reads the core API at `config('ai-finops.routes.prefix')`.

> **Access control.** Restrict **both** `ai-finops-admin.route.middleware` **and**
> `ai-finops.routes.auth_middleware` to platform administrators. The core HTTP API
> (`UsageController` and the other privileged endpoints) does **not** isolate tenants:
> with only the default `auth` middleware, any authenticated user can read every
> tenant's usage, budgets and settings.

> Built assets ship with the package. Building from source: `npm ci && npm run build`.

---

## Stack

React 19 · Vite 6 · Tailwind v4 · TypeScript · React Router 7 · TanStack Query. The visual design
system is a pixel-perfect port of the approved prototype (`resources/css/design-system.css`). PHP
side is a thin Laravel package: a Blade shell + a Vite manifest reader serving the SPA.

## Compatibility

| | Admin 1.6 |
|---|---|
| PHP | `^8.3` (CI: 8.3 / 8.4 / 8.5) |
| Laravel | 12 \| 13 |
| `padosoft/laravel-ai-finops` | `^1.7 \|\| ^2.0` |
| `laravel/ai` | require-dev `^1.6` (core 2.0 hosts need the same); not a runtime dependency of the admin |

See [UPGRADE.md](UPGRADE.md) when moving a 1.5.x install onto this release, and the core upgrade
guide before jumping FinOps 1.7 → 2.0.

## Configuration

`config/ai-finops-admin.php`: `route.prefix` (default `admin/ai-finops`), `route.middleware`
(default `['web','auth']`), `api_base` (defaults to the core prefix), `app_name`, `logout_url`.
Replace the default `auth` with a platform-admin gate, and apply the same restriction to the core
`ai-finops.routes.auth_middleware` (default `['auth']`).

## Screenshots

A tour of the panel. Every screen is wired to live `laravel-ai-finops` endpoints — no mocks.

### Dashboard

KPIs, spend trend, top-models donut, budget burn and anomalies — in both themes.

![Dashboard (light)](resources/screenshots/Ai-Finops-Web-Panel-dashboard.png)
![Dashboard (dark)](resources/screenshots/Ai-Finops-Web-Panel-dashboard-dark.png)

### Usage & Call/Trace

Filterable ledger, per-call detail and the agentic per-step cost flame-graph.

![Usage Explorer](resources/screenshots/Ai-Finops-Web-Panel-usage.png)
![Usage detail](resources/screenshots/Ai-Finops-Web-Panel-usage-details.png)
![Call / Trace](resources/screenshots/Ai-Finops-Web-Panel-call-trace.png)

### Pricing

LiteLLM mirror + sync, with local per-model overrides.

![Pricing registry](resources/screenshots/Ai-Finops-Web-Panel-pricing-registry.png)
![Pricing override](resources/screenshots/Ai-Finops-Web-Panel-pricing-registry-override.png)

### Governance — Budgets, Policies, Approvals, Chargeback, Alerts

Hierarchical budgets, the policy DSL, the approval queue, chargeback allocation and the alert center.

![Budgets](resources/screenshots/Ai-Finops-Web-Panel-budget.png)
![Policies (DSL)](resources/screenshots/Ai-Finops-Web-Panel-policies-DSL.png)
![Approvals](resources/screenshots/Ai-Finops-Web-Panel-approvals.png)
![Chargeback](resources/screenshots/Ai-Finops-Web-Panel-chargeback.png)
![Alerts](resources/screenshots/Ai-Finops-Web-Panel-alert.png)

### Intelligence — Forecast, Routing, What-if, Price Watch, Credits

Month-end forecasting & anomalies, cost-aware routing, the what-if simulator, the provider price watcher and prepaid credit pools.

![Forecast & anomalies](resources/screenshots/Ai-Finops-Web-Panel-forecast-e-anomaly.png)
![Cost-aware routing](resources/screenshots/Ai-Finops-Web-Panel-cost-aware-routing.png)
![What-if simulator](resources/screenshots/Ai-Finops-Web-Panel-what-if-simulator.png)
![Price watcher](resources/screenshots/Ai-Finops-Web-Panel-price-whatcher.png)
![Credit pools](resources/screenshots/Ai-Finops-Web-Panel-credit-pools.png)

### Copilot, CO₂/ESG, Settings & Diagnostics

A natural-language FinOps copilot, carbon/ESG footprint, settings and the diagnostics workbench.

![FinOps Copilot](resources/screenshots/Ai-Finops-Web-Panel-Copilot.png)
![CO₂ / ESG](resources/screenshots/Ai-Finops-Web-Panel-ESG.png)
![Settings](resources/screenshots/Ai-Finops-Web-Panel-settings.png)
![Diagnostics](resources/screenshots/Ai-Finops-Web-Panel-diagnostic.png)

## Testing

```bash
composer install && vendor/bin/phpunit   # PHP: shell renders + bootstrap
npm ci && npm run test                    # Vitest: components + screens
npm run build                             # Vite production build
```

CI runs PHP (8.3/8.4/8.5) × Laravel 12|13 against FinOps `^1.7` and `^2.0`, plus JS build/test and Playwright, on every PR.

## License

Apache-2.0 © [Padosoft](https://github.com/padosoft)
