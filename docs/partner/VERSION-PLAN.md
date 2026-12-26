---
id: CDS-VERSION-PLAN
title: "Crayola Design Studio · version plan"
authority: project-version-planning
updated: "2026-12-26"
timezone: Asia/Kolkata
owner: project-owner
scope: [crayoladesignstudio, portfolio-frontend, sales-intelligence, digital-marketing-os]
share_tier: repo-safe
current: v1-shipped-v2-in-progress-v3-pending-acceptance
checkpoint_target: "2026-12-27"
next_action: complete-v2-content-and-verify-v3-acceptance
reviewed_master: "e8bbf3f"
tags: [version-history, archviz, references, seo, aeo, geo, sales-intelligence, laravel, alpine, release-planning, ssot]
---

# Crayola Design Studio · version plan

**Single source of truth for Crayola Design Studio** · 26 December 2026

**Current checkpoint — target `2026-12-27` (`v1` shipped, `v1.x` queued, `v2` partial, `v3` acceptance pending, `v4a`/`v4b` planned).** The live portfolio foundation and privacy-safe PostHog sales-intelligence proxy are in the repository (`master` through `e8bbf3f`). Foundation doc/token debt (`todo.md`) is folded into `v1.x`. Remaining `v2` content items (About page, team members, humanized UX copy, exact spec figures) and live `v3` acceptance checks remain open ahead of the `v4a` operational backend on `cds.charnithi.com`.

[Vision and principles](#original-vision-and-principles) · [Version labels](#reading-the-version-labels) · [Version history & roadmap](#why-each-version-exists) · [Acceptance gates](#v1v3-acceptance-gates) · [v4 handoff](#v4-handoff--cds-charnithicom-and-alpine-cutover) · [Updating this plan](#how-to-maintain-this-record)

## Original vision and principles

Crayola Design Studio exists to present architectural 3D rendering and interior visualization work with the calm, monumental authority of an architectural monograph — attracting B2B developers, architects, and luxury residential clients while connecting real visitor interest to measurable studio conversations.

Each generation builds deliberately on the previous one without throwing away working data or visual craft:

1. **Craft before hype.** Every layout decision traces back to verified architectural and editorial references rather than generic agency templates.
2. **Real facts, zero placeholders.** Team bios, project dimensions, turnaround figures, and client metrics must be verified from studio records before publication.
3. **Performance and visibility together.** Aesthetics, WCAG contrast, self-hosted fonts, Core Web Vitals, SEO/AEO/GEO manifests, and single-pass server compression must pass together (see `.agents/skills/production-seo-performance/SKILL.md`).
4. **Privacy-safe intelligence.** Sales telemetry informs studio follow-up through a scoped server proxy without exposing secrets or leaking personal data.
5. **Reversible, incremental migration.** Stand up the new operational stack on a dedicated domain (`cds.charnithi.com`), retire legacy WordPress completely, and preserve the studio's structured JSON data when moving from React + Vite to Alpine.js.
6. **Maintainable by the next human.** SMACSS stylesheets, design tokens (`tokens.css`), clear root docs (`AGENTS.md`, `DESIGN.md`), and atomic conventional commits keep the codebase readable.

## Reading the version labels

| Label | Meaning | Status & evidence |
|---|---|---|
| `v1` | Architectural 3D rendering visual & UX foundations | **Shipped** — Sep–Nov 2026 foundation on `master`, grounded in 8 verified reference sites. |
| `v1.x` | Foundation documentation & design-system token cleanup | **Planned** — tracked in [`todo.md`](../../todo.md) (`AGENTS.md`, `GEMINI.md`, `DESIGN.md`, `tokens.css` drift). |
| `v2` | SEO, AEO & GEO search visibility and editorial trust | **Partial / In Progress** — technical/AI manifests & CWV shipped (`a5ab8a3`, `c9878d3`); About, team, humanized copy & exact specs pending. |
| `v3` | Sales intelligence tracking & spatial case study | **Shipped / Acceptance Pending** — proxy & dashboard landed in `7a90f51`; live acceptance & public SpaceClocker link pending. |
| `v4a` | Digital Marketing Operational System (`cds.charnithi.com`) | **Planned** — Laravel + Livewire + Alpine + Volt + Laravel Boost MCP; complete WordPress removal. |
| `v4b` | Public portfolio cutover (React + Vite → Alpine + JSON) | **Planned** — replace React + Vite with Alpine.js consuming the existing JSON data structure from `frontend-react/src/data/`. |

## Why each version exists

### v1 · Architectural 3D rendering visual & UX foundations

**Status: Shipped** · `master` (`d52cf54` → `2702a97`, Sep–Nov 2026)

**The experience.** Architectural visualization studios need websites that feel spacious, tactile, and credible — letting 4K renders, walkthroughs, and 360° spaces command attention while remaining usable across desktop, tablet, and mobile (`900px` / `640px` / `480px`).

**The response.** Built the React + Vite portfolio with SMACSS-organized CSS, dual-resolution HLS video, embedded 360° panorama viewer (`PanoramaViewer.jsx`), self-hosted `.woff2` fonts (`aeecefe`), and responsive masterplan/project showcase layouts.

#### Verified foundational reference sites (client & studio benchmarks)

| # | Reference site | URL | Purpose in Crayola Design Studio |
|---|---|---|---|
| 1 | **Immerssa Studios** | https://immerssastudios.com/ | Overall aesthetic mood: light, minimalist, airy, and natural visual tone. |
| 2 | **Impact Design** | https://impactdesign.co.in/ | About page benchmark: studio story, team presentation, process, and philosophy. |
| 3 | **ZOA 3D** | https://zoa3d.com/ | Primary 3D ArchViz typography & monumental scale (`14vw` display headings, `0.82` line-height, bold geometric/grotesk contrast). |
| 4 | **EP TWO** | https://eptwo.com/ | Commercial real estate marketing & architectural branding (`Exchange` serif + `Barlow` grotesk, disciplined grid metadata). |
| 5 | **Omegarender** | https://omegarender.com/ | Service delivery framing, commercial positioning, and 3D architectural pipeline presentation. |
| 6 | **Redbox Interiors** | https://www.instagram.com/redbox_interiors/ | Regional interior design execution benchmark and client communication style. |
| 7 | **Visme Brand Fonts** | https://visme.co/blog/brand-fonts/ | Typography personality, weight, and scale alignment with the Creator/Architect archetype. |
| 8 | **360° Tour Prototype** | https://strong-dodol-2aa1be.netlify.app/ | Embedded 360° panorama viewer pattern (wired in `PanoramaViewer.jsx`). |

> Keep this table strictly source-backed. Add new client references only with a verified URL and explicit purpose.

**What drove `v1.x`.** Fast feature delivery created documentation and CSS token drift (`0` `var(--space-*)` and `0` `var(--text-*)` usages vs. hardcoded hex values across `modules/` and `layout/`).

---

### v1.x · Foundation docs & design-system token debt

**Status: Planned** · Tracked in [`todo.md`](../../todo.md)

**The experience.** Future maintainers and AI agents need one authoritative map of the codebase and enforced design tokens before expanding content and migrations.

**Scope.**
- Add root `AGENTS.md`, thin pointer `GEMINI.md`, and canonical `DESIGN.md` (followed post-launch by `EXPERIENCE.md` and `README.md`).
- Complete `frontend-react/src/styles/theme/tokens.css` with `--whatsapp`, standardized dark surface tiers, `--radius-*`, `--shadow-*`, and `--z-*` layers.
- Verify spacing scale naming (`--space-16` `72px` / `--space-24` `112px` vs. strict `4px × n`) and begin incremental replacement of hardcoded `#F5A800`, white, `#25D366`, and `#141414` values.
- Add lightweight drift checks to the pre-release audit script.

---

### v2 · SEO, AEO & GEO search visibility

**Status: Partial / In Progress** · Technical baseline shipped (`a5ab8a3`, `c55e452`, `c9878d3`); editorial content pending

**Already shipped.**
- Agent discoverability manifests: `/llms.txt` and `/.well-known/ard.json`.
- Single-pass `mod_deflate` compression (`c55e452`), WebP logos, responsive mobile hero poster, and footer AA contrast (`a5ab8a3`).
- `production-seo-performance` Gate 5 cross-layer coupling invariants, references, and automated audit script updates (`c9878d3`).

**Remaining `v2` deliverables (`todo`).**
- **About page:** Studio story, process, and philosophy benchmarked on [Impact Design](https://impactdesign.co.in/).
- **Team members:** Real studio names, roles, and concise bios (no placeholder profiles).
- **Humanized UX copy:** Edit key pages and microcopy so tone reads naturally like the studio rather than generic AI text.
- **Exact spec figures:** Verified project areas (sq. ft.), render turnaround times, deliverable counts, and scope figures.

**What drove `v3`.** Search visibility brings qualified architects and developers to the portfolio; sales intelligence reveals which projects, spaces, and flows actually hold their attention.

---

### v3 · Sales intelligence tracking

**Status: Shipped / Acceptance Pending** · `7a90f51` (`2026-11-28`)

**The experience.** The studio needs privacy-safe insight into how visitors explore projects, walkthroughs, and spatial layouts so follow-ups are timely and grounded in real interest.

**What shipped.**
- Privacy-safe PostHog PHP proxy: `frontend-react/public/api/sales-intel.php` (explicitly un-ignored in `.gitignore`).
- Multi-visitor dashboard: `frontend-react/src/pages/SalesIntelligence.jsx`.

**Case study reference (internal & public credit).**
- **SpaceClocker — Spatial Interactive UI:** https://productions.charnithi.com/case-studies/spatial-interactive-ui
- *Pending wiring:* Add a public reference link in the Crayola Design Studio site footer / case-study credit section so visitors can inspect the spatial interactive UI case study directly.

**What drove `v4`.** Once visual craft, visibility, and sales intelligence are proven, marketing operations need a clean, self-owned Laravel platform — with zero legacy WordPress baggage and live agent tooling.

---

### v4a · Digital Marketing Operational System (`cds.charnithi.com`)

**Status: Planned** · Dedicated ops domain before public cutover

**Goal.** Stand up the studio's essential digital marketing operational system on **`cds.charnithi.com`** and **completely remove WordPress** (`wp-admin/`, `wp-includes/`, `wp-content/`, `wp-config.php`).

**Target stack.**
- **Laravel** + **Livewire** + **Alpine.js** + **Volt**
- **Laravel Boost MCP** — ten MCP tools built for Laravel apps, giving coding agents live access to inspect the database, read logs, run queries, and search version-matched documentation.

**Key deliverables.**
- Provision `cds.charnithi.com` with staging/production separation and zero-secret-leak `.env` discipline.
- Migrate leads, sales-intelligence workflows, campaign tracking, and content management into Laravel + Livewire + Volt.
- Enable Laravel Boost MCP in local/staging development with read/write guardrails documented in `AGENTS.md`.
- Complete WordPress removal audit: verify no remaining WordPress core files, unused `.php` endpoints, or broken SEO URLs (map 301 redirects where needed).

---

### v4b · Public portfolio cutover (React + Vite → Alpine + JSON)

**Status: Planned** · Follows `v4a` stability on `cds.charnithi.com`

**Goal.** Simplify the public portfolio runtime by replacing **React + Vite** with **Alpine.js** powered directly by the structured **JSON project data** already refined in `frontend-react/src/data/`.

**Key deliverables.**
- Preserve schema parity and asset paths from the existing React JSON data structure.
- Maintain visual parity with the 8 `v1` references, `DESIGN.md` tokens, and `v2` SEO/AEO/GEO metadata (`llms.txt`, `ard.json`, Schema.org `@graph`).
- Pass the full `production-seo-performance` Gate 1–5 audit before switching live traffic.

## v1–v3 acceptance gates

Checkpoint target: **`2026-12-27`**

| Gate | Version | Verification required |
|---|---|---|
| Production build | `v1` / `v2` | `npm --prefix frontend-react run build` completes cleanly with zero errors. |
| SEO / CWV / Cross-layer audit | `v2` | `python3 .agents/skills/production-seo-performance/scripts/audit_production_readiness.py` passes Gates 1–5. |
| Reference traceability | `v1` | All 8 reference sites in this document remain accurate and aligned with live sections. |
| Editorial trust | `v2` | About page, real team members, humanized UX copy, and exact spec figures verified by studio owner. |
| Sales intel proxy & dashboard | `v3` | Live smoke test confirms `sales-intel.php` proxy returns clean data without leaking secrets and `SalesIntelligence.jsx` renders multi-visitor views accurately. |
| SpaceClocker public credit | `v3` | Public link to `https://productions.charnithi.com/case-studies/spatial-interactive-ui` verified in footer/case-study credit. |

## v4 handoff · `cds.charnithi.com` and Alpine cutover

1. **Before starting `v4a`:** Close `v1.x` (`AGENTS.md`, `GEMINI.md`, `DESIGN.md`) and sign off `v1–v3` acceptance gates.
2. **During `v4a`:** Keep WordPress isolated and scheduled for removal; never expose Laravel Boost MCP write/query access directly on public production endpoints without explicit approval and audit logging.
3. **Before starting `v4b`:** Export and validate the canonical JSON schema from `frontend-react/src/data/` so Alpine templates consume one clean data contract with zero content regression.

## How to maintain this record

- Update statuses and commit SHAs when a milestone lands on `master` (never mark a gate passed without verification evidence).
- Keep this file **repo-safe** (`share_tier: repo-safe`). Store private partner reflections or personal motivations only in local `.agents/memory/` (gitignored).
- Record new client reference sites only with a verified URL and explicit design purpose.
- Track tactical debt and checklists in [`todo.md`](../../todo.md); keep strategic version intent, references, and acceptance gates here.
