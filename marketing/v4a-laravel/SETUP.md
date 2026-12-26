# v4a Setup — `cds.charnithi.com` (Laravel + Livewire + Alpine + Volt + Boost MCP)

> **Environment status (verified 2026-12-26):** `php`, `composer`, and `laravel` are **not installed** in this local shell (`node v26.15.1` and `npm 12.2.3` are available). This directory holds the reproducible scaffold, `.env.example`, and WordPress removal checklist so `cds.charnithi.com` can be bootstrapped cleanly on a PHP 8.3+ host or after installing Laravel Herd / PHP + Composer locally.

## Target Stack

- **Domain:** `cds.charnithi.com` (dedicated Digital Marketing Operational System)
- **Backend & UI:** Laravel + Livewire + Alpine.js + Volt
- **Agent Tooling:** **Laravel Boost MCP** (10 MCP tools giving coding agents live access to inspect DB schema, read logs, run queries, and search version-matched Laravel documentation)
- **Data Contract:** Consumes the canonical JSON exported by `node scripts/export_marketing_json.mjs` (`marketing/data/projects.json`, `site_content.json`, `team_roster.json`)

## Quick Bootstrap (Run on PHP 8.3+ / Composer Environment)

```bash
bash marketing/v4a-laravel/bootstrap-cds.sh ./cds-app
```

## Manual Steps

1. Create Laravel app and install Livewire + Volt:
   ```bash
   composer create-project laravel/laravel cds-app
   cd cds-app
   composer require livewire/livewire livewire/volt
   php artisan volt:install
   ```
2. Install **Laravel Boost MCP** (local/staging only):
   ```bash
   composer require laravel/boost --dev
   php artisan boost:install
   ```
3. Copy `marketing/v4a-laravel/.env.example` keys into `.env` (never commit `.env` or secrets).
4. Import `marketing/data/projects.json` and `marketing/data/site_content.json` into a seeder or serve directly from `storage/app/portfolio/`.
5. Configure PostHog / Sales Intelligence webhook & proxy endpoint under `/api/sales-intel` (replacing `frontend-react/public/api/sales-intel.php` once verified).

## Security & MCP Guardrails

- Run **Laravel Boost MCP** strictly on **local / staging** environments (`APP_ENV=local` or `APP_ENV=staging`).
- Never expose unauthenticated DB query or log-reading MCP endpoints on public production.
- Keep `APP_DEBUG=false` and `noindex, nofollow` on staging domains (Gate 1 from `AGENTS.md`).

## Complete WordPress Removal Checklist (Execute Only After Backup & Approval)

> Do **not** run destructive deletion until DNS, redirects, and live `cds.charnithi.com` smoke tests are verified.

- [ ] Export/backup any needed legacy WordPress content, media, and URLs.
- [ ] Map legacy WordPress URLs to `301` redirects in `.htaccess` / Nginx / Laravel routes.
- [ ] Verify zero active dependencies on `wp-admin/`, `wp-includes/`, `wp-content/`, `wp-config.php`, `xmlrpc.php`.
- [ ] Remove local/server WordPress files (`wp-admin/`, `wp-includes/`, `wp-content/`, `wp-*.php`, `xmlrpc.php`, `license.txt`, `readme.html`).
- [ ] Re-run `python3 .agents/skills/production-seo-performance/scripts/audit_production_readiness.py` from repo root and confirm **0 failures** (previously only WP + `sprint/` triggered warnings/failures).
