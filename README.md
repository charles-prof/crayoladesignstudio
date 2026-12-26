# Crayola Design Studio

Architectural 3D visualization portfolio and digital marketing operational platform (`v1`–`v4`).

## Project Docs

- [`AGENTS.md`](AGENTS.md) — Agent rules, directory map, hard gates, and commit discipline.
- [`DESIGN.md`](DESIGN.md) — Design tokens, color palette, typography scale, spacing grid, and drift policy.
- [`EXPERIENCE.md`](EXPERIENCE.md) — Responsive behavior, hero media, interactive drawers, and motion contract.
- [`docs/partner/VERSION-PLAN.md`](docs/partner/VERSION-PLAN.md) — `v1`–`v4` roadmap and reference sites.
- [`todo.md`](todo.md) — Active backlog and foundation tracking.

## Architecture Overview

| Layer | Location | Stack |
|---|---|---|
| Public portfolio (current) | `frontend-react/` | React + Vite, SMACSS CSS, self-hosted `.woff2` fonts, HLS video, Photo Sphere Viewer 360° |
| Sales Intelligence proxy | `frontend-react/public/api/sales-intel.php` | Privacy-safe PostHog PHP proxy |
| Marketing / Ops app (`v4a` staging) | `marketing/cds-app/` | Laravel + Livewire + Alpine + Volt (MariaDB on Plesk, PHP 8.5) |
| Marketing pilot docs | `marketing/b2b-pilot/` | Outreach, brand voice, and content calendar CSV/ICS |

## Local Development

```bash
# Public React portfolio
npm --prefix frontend-react install
npm --prefix frontend-react run dev

# Laravel / Livewire / Volt ops app (v4a)
cd marketing/cds-app && composer install
php artisan serve
```

## Build & Verification

Run before committing changes or deploying:

```bash
# Production build (React portfolio)
npm --prefix frontend-react run build

# Pre-release SEO, CWV, GEO manifests & coupling audit (Gates 1–5)
python3 .agents/skills/production-seo-performance/scripts/audit_production_readiness.py

# Laravel test suite (v4a)
cd marketing/cds-app && php artisan test
```

## Key Guardrails

- Never commit secrets (`.env`, `.posthog-secret`, `.ftp-secret`), large `.mp4` files, or `.agents/memory/`.
- Never index staging/preview environments (`noindex, nofollow, noarchive, nosnippet` on `cds.charnithi.com`).
- Keep local-only Laravel Boost MCP files (`.mcp.json`, `boost.json`, `.agents/`, `.claude/`) out of `cds-deploy`.
- Prefer `var(--*)` design tokens from `frontend-react/src/styles/theme/tokens.css` over new raw hex values.
