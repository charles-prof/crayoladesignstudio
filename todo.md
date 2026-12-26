# TODO — Design System & Documentation Foundation

Tracked on **2026-12-26** from the codebase audit of `frontend-react/src/styles/` and repo root.
Scope is intentionally deferred from the **2026-12-27** target delivery window unless explicitly prioritized.

---

## 1. Missing Project Documentation (Root `.md` Files)

Currently, the repo has **0** project-level Markdown docs (only two `_bmad/*/v6-shims/README.md` files).

- [x] **`AGENTS.md`** — Single source of truth for AI agents (project stack, SMACSS layout, build/audit commands, deploy rules, hard gates, links to `.agents/skills/*`).
- [x] **`GEMINI.md`** — Thin pointer stub referencing `AGENTS.md` (and `DESIGN.md`) so Gemini sessions load the same guardrails without duplicating content.
- [x] **`DESIGN.md`** — Canonical design system spec grounded in `frontend-react/src/styles/theme/tokens.css` (color palette, contrast rules, 4pt/8pt spacing grid, fluid type scale, breakpoints, elevation, radii, z-index layers).
- [x] **`EXPERIENCE.md`** — Responsive behavior contract (`900px` / `640px` / `480px`), hero media rules, interactive drawers, and motion guidelines.
- [x] **`README.md`** — Human onboarding, local dev, build, audit, and deployment overview.

---

## 2. Design System Token & Grid Foundation (`tokens.css`)

Source file: `frontend-react/src/styles/theme/tokens.css`

### Verified Drift Audit (as of 2026-12-26)
- `var(--space-*)` usages across `frontend-react/src/`: **0** (all spacing uses raw `rem`/`px`)
- `var(--text-*)` usages across `frontend-react/src/`: **0** (all typography uses raw sizes)
- Color token `var(--*)` usages: **49**
- Hardcoded hex colors in `modules/` and `layout/`:
  - `#F5A800` (should be `var(--gold)`): **120**
  - `#ffffff` / `#FFFFFF` / `#fff` (should be `var(--white)`): **92**
  - `#25D366` (WhatsApp green — not yet tokenized): **36**
  - `#141414` (should be `var(--fg)`): **35**
  - Off-brand drift variants (`#fbbf24`, `#f59e0b`, `#181818`, `#111111`, `#0D0D0D`, `#0c0c0c`): **39+**

### Missing Token Categories
- [x] **Brand / Accent / Third-Party:** Added `--whatsapp: #25D366`, `--whatsapp-hover: #20BD5A`, and standardized dark surface tiers (`--surface-obsidian`, `--surface-elevated`, `--surface-card`).
- [x] **Border Radii:** Added `--radius-xs`, `--radius-sm`, `--radius-md`, `--radius-lg`, `--radius-pill`.
- [x] **Elevation / Shadows:** Added `--shadow-card`, `--shadow-dialog`, `--shadow-cta`.
- [x] **Stacking Context (`z-index`):** Added `--z-base`, `--z-bg`, `--z-header`, `--z-drawer`, `--z-modal`, `--z-widget` (prevents `z-index: -1` black-screen regressions like `1bbf7b2` and `2702a97`).
- [x] **8pt / 4pt Spacing Scale Verification:** Documented `--space-16` (`4.50rem` / `72px`) and `--space-24` (`7.00rem` / `112px`) as legacy aliases alongside strict `4px × n` note in `tokens.css` and `DESIGN.md`.

---

## 3. Incremental Adoption & Automated Enforcement

- [x] **Incremental Refactor Rule:** Require new/edited CSS modules in `frontend-react/src/styles/modules/` and `layout/` to use `var(--*)` tokens instead of raw hex values, raw `px`/`rem` spacing, or arbitrary `z-index` numbers.
- [x] **Light/Dark Consolidation:** Replaced **304** hardcoded canonical hex occurrences (`#F5A800`, `#25D366`, `#20BD5A`, `#FFFFFF`/`#fff`, `#141414`, `#111111`, `#181818`, `#0C0C0C`) across 18 SMACSS files in `modules/`, `layout/`, and `state/`.
- [ ] **Drift Audit Check:** Add a lightweight check (in `scripts/` or `.agents/skills/production-seo-performance/scripts/audit_production_readiness.py`) that flags new hardcoded brand hex colors, off-grid spacing values, or unregistered `z-index` layers.
- [x] **Pre-Commit / Verification Gate:** Documented running `npm --prefix frontend-react run build` plus the readiness audit in `AGENTS.md` and `README.md`.

---

## 4. `VERSION-PLAN.md` Gaps & Open Decisions (`v1–v4`)

Mirroring the structure of `~/Projects/agent-skills/docs/partner/VERSION-PLAN.md`. Track these open gaps before authoring `VERSION-PLAN.md`:

### Decisions Needed Before Writing `VERSION-PLAN.md`
- [ ] **Location & Privacy Boundary (`share_tier`):** Choose `docs/partner/VERSION-PLAN.md` vs. `docs/VERSION-PLAN.md` and confirm whether to keep it client/repo-safe (no `share_tier=private` personal notes) or partner-private.
- [ ] **Version Status Labels:** Confirm exact status tags against git history:
  - `v1` — Shipped baseline (Sep–Nov 2026 visual foundation + 8 reference sites)
  - `v2` — Partial / In Progress (`llms.txt`, `ard.json`, self-hosted fonts, CWV done; content items below pending)
  - `v3` — Shipped / Acceptance Pending (`7a90f51` PostHog proxy + `SalesIntelligence.jsx` + SpaceClocker case study)
  - `v4` — Planned (complete WordPress removal → Laravel + Livewire + Alpine + Volt + Boost MCP)
- [ ] **Where `todo.md` Cleanup Slots:** Decide whether Sections 1–3 (`AGENTS.md`, `GEMINI.md`, `DESIGN.md`, `tokens.css` drift) belong to `v1.x`, `v2`, or a cross-cutting `Foundation Hygiene` track.

### Version-Specific Content & Architecture Gaps
- [ ] **v1 — Architectural 3D Rendering Visual & UX Foundations:**
  - Map all **8 verified reference sites** with their purpose and target section/component (`immerssastudios.com`, `impactdesign.co.in`, `zoa3d.com`, `eptwo.com`, `omegarender.com`, `instagram.com/redbox_interiors`, `visme.co/blog/brand-fonts/`, `strong-dodol-2aa1be.netlify.app`).
  - Confirm if any additional client-provided reference sites are still missing.
- [ ] **v2 — SEO, AEO & GEO Search Visibility:**
  - Build **About page** (benchmarked on `impactdesign.co.in`: story, process, philosophy).
  - Add real **Team Members** section (names, roles, bios — no placeholders).
  - Complete **humanized UX copy** pass (replace generic/robotic copy).
  - Populate **exact spec figures** (verified sq. ft., turnaround times, deliverable counts, project metrics).
- [ ] **v3 — Sales Intelligence Tracking:**
  - Define acceptance criteria & live verification for `frontend-react/public/api/sales-intel.php` and `frontend-react/src/pages/SalesIntelligence.jsx`.
  - Document the **SpaceClocker case study** (`https://productions.charnithi.com/case-studies/spatial-interactive-ui`) link and decide if it appears publicly on the site or only in internal case references.
- [ ] **v4 — Digital Marketing Operational System (Remove WP → Laravel):**
  - Decide frontend topology: **keep React + Vite** public 3D portfolio + Laravel/Livewire/Alpine/Volt ops backend, **vs. full rewrite** replacing both WordPress and React.
  - Scope complete **WordPress removal** (root `wp-admin/`, `wp-includes/`, `wp-content/`, `wp-config.php`, URL redirects, and data migration).
  - Define **Laravel Boost MCP** integration plan (10 MCP tools: live DB inspection, logs, queries, version-matched docs) with staging/production guardrails.

### Operational & Repo Hygiene Gaps
- [x] **Gitignore Partner Memory:** `.agents/memory/` added to `.gitignore` (`aeac43b`).
- [ ] **Target Date Reconciliation:** Reconcile `2026-12-27` (partner registry) vs. `2026-12-25` (`managing-partner/projects.db`) against competing `2026-12-28` deadlines (`chitramaya`, `pmktemplearchitect`, `shanvi`).
