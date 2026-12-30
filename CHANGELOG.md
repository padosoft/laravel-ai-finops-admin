# Changelog

All notable changes to `padosoft/laravel-ai-finops-admin` are documented here.

## 1.6.0 — unreleased

### Added
- Compatibility with `padosoft/laravel-ai-finops` **^2.0** (tested against 2.0.1) while keeping **^1.7**.
- Pricing **Sync all** understands the 2.0 queued contract (`HTTP 202`, `{queued, models, synced_at}`) and still accepts the 1.x inline `{synced, models}` response.
- Usage Explorer detail shows `user_id` and `key_source` when the ledger row carries them (2.0 records both).
- Cost-aware Routing copy states that `recommend()` is advisory and that a failed provider is never switched automatically (`no_implicit_fallback`).
- PHPUnit coverage against the real core API for both majors; CI matrix PHP 8.3/8.4/8.5 × FinOps `^1.7` / `^2.0` (with `laravel/ai` `^1.6` on the 2.0 jobs).
- Playwright `^1.61` so `playwright install` works on GitHub `ubuntu-latest` (Ubuntu 26.04).

### Changed
- `composer.json` requires `padosoft/laravel-ai-finops`: `^1.7 || ^2.0`.
- PHP `^8.3` and Laravel 12|13 stay aligned with the core. The admin package itself does not depend on `laravel/ai`; hosts on core 2.0 need `laravel/ai` `^1.6`.

## 1.5.1 — 2026-08-25

- Require core `^1.7` (run-shape fields).
