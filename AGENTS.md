# AGENTS.md — Crayola Design Studio

Single source of truth for AI agents working in this repository.
Keep changes atomic, reversible, and grounded in verified files.

## Project Overview & Roadmap

- **Stack (current):** React + Vite (`frontend-react/`), SMACSS CSS (`frontend-react/src/styles/`), self-hosted `.woff2` fonts, dual-resolution HLS video, Photo Sphere Viewer 360° tours, and privacy-safe PostHog PHP proxy (`frontend-react/public/api/sales-intel.php`).
- **Strategic plan:** [`docs/partner/VERSION-PLAN.md`](docs/partner/VERSION-PLAN.md) (`v1` Shipped → `v1.x` Foundation Docs/Tokens → `v2` SEO/AEO/GEO → `v3` Sales Intelligence → `v4a` `cds.charnithi.com` Laravel/Livewire/Alpine/Volt + Boost MCP & WP removal → `v4b` React→Alpine + JSON cutover).
- **Tactical backlog:** [`todo.md`](todo.md).
- **Design system spec:** [`DESIGN.md`](DESIGN.md).
- **Local partner memory:** `.agents/memory/` is **gitignored** — never commit `episodes.db` or private reflections to the repository.

## Directory Map

- `frontend-react/src/components/` — Reusable UI (`Layout.jsx`, `CinematicExperience.jsx`, `PanoramaViewer.jsx`, `RudraMasterplan.jsx`, `AnthemShowcase.jsx`, `SalzgitterShowcase.jsx`, `CommercialWalkthrough.jsx`, `WhatsAppWidget.jsx`).
- `frontend-react/src/pages/` — Route pages (including `SalesIntelligence.jsx`).
- `frontend-react/src/data/` — Structured portfolio data (`projects.js`, `site_content.json`).
- `frontend-react/src/styles/` — SMACSS layers: `theme/`, `base/`, `layout/`, `modules/`, `state/`.
- `frontend-react/public/api/sales-intel.php` — Privacy-safe PostHog proxy (explicitly un-ignored in `.gitignore`).
- `.agents/skills/` — Repo-local skills (see Hard Gates below).

## Build & Verification Commands

Run before committing code changes or claiming completion:

```bash
# Production build
npm --prefix frontend-react run build

# Pre-release SEO, CWV, GEO manifests & cross-layer coupling audit (Gates 1–5)
python3 .agents/skills/production-seo-performance/scripts/audit_production_readiness.py
```

## Non-Negotiable Hard Gates

1. **SEO / CWV / Cross-Layer Integrity (Gates 1–5):** Follow [`.agents/skills/production-seo-performance/SKILL.md`](.agents/skills/production-seo-performance/SKILL.md):
   - Never index staging/preview/dev environments or inject Schema.org on non-production domains.
   - Keep `100%` self-hosted `.woff2` fonts, explicit `width`/`height`/`alt` on `<img>`, and zero FOUC.
   - Never put `z-index: -1` on background layers inside opaque `#root`/`body`/`html`.
   - Use single-pass compression (`mod_deflate` OR `.gz`, never stacked) and never `immutable` cache HTML.
   - Keep `/llms.txt` and `/.well-known/ard.json` valid and reachable (not caught by SPA fallbacks).
2. **Design Tokens & SMACSS Discipline:** New or edited CSS in `modules/` and `layout/` should prefer `var(--*)` tokens from `frontend-react/src/styles/theme/tokens.css` rather than introducing new raw hex colors or off-scale spacing. See [`DESIGN.md`](DESIGN.md).
3. **Responsive Interactive UI:** Transform desktop floating overlays into in-flow sequential panels below `900px` (`--bp-nav`). See [`.agents/skills/responsive-interactive-ui/SKILL.md`](.agents/skills/responsive-interactive-ui/SKILL.md).
4. **Large Media & Secrets:** Never commit `.mp4`/`.mov`/`.webm` (>100 MB), `.posthog-secret`, `.ftp-secret`, or `.agents/memory/`. They are gitignored.
5. **Atomic Conventional Commits:** Commit only scoped changes belonging to the current task (`feat(...)`, `fix(...)`, `docs(...)`, `chore(...)`). Do not push or touch production servers without explicit approval.
6. **Legacy WordPress:** WordPress core files (`wp-admin/`, `wp-includes/`, `wp-content/`, `wp-config.php`) are gitignored and scheduled for complete removal in `v4a` (`cds.charnithi.com`). Do not add new WordPress dependencies.

## Key Local Skills

- [`.agents/skills/production-seo-performance/SKILL.md`](.agents/skills/production-seo-performance/SKILL.md) — SEO/AEO/GEO, CWV, and Gate 5 coupling matrix.
- [`.agents/skills/responsive-interactive-ui/SKILL.md`](.agents/skills/responsive-interactive-ui/SKILL.md) — Responsive 3D/spatial layouts & breakpoint rules.
- [`.agents/skills/fast-project-onboarding/SKILL.md`](.agents/skills/fast-project-onboarding/SKILL.md) — Batch WebP conversion & fast showcase onboarding.
- [`.agents/skills/heavy-task-strategy/SKILL.md`](.agents/skills/heavy-task-strategy/SKILL.md) — Multi-asset transcoding and site-wide audits.
