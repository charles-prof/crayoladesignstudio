# DESIGN.md — Crayola Design Studio Design System

Canonical design-system specification grounded in [`frontend-react/src/styles/theme/tokens.css`](frontend-react/src/styles/theme/tokens.css).
Visual direction and all 8 verified reference benchmarks live in [`docs/partner/VERSION-PLAN.md`](docs/partner/VERSION-PLAN.md).

## 1. Visual Direction

- **Architectural mood:** Light travertine limestone canvas paired with deep obsidian stage contrast — calm, spacious, and monumental.
- **Core references:** [Immerssa Studios](https://immerssastudios.com/) (light/airy mood), [ZOA 3D](https://zoa3d.com/) (monumental `14vw` display scale, `0.82` leading), [EP TWO](https://eptwo.com/) (serif + grotesk branding & grid metadata), [Impact Design](https://impactdesign.co.in/) (About/team/process benchmark), [Omegarender](https://omegarender.com/) (3D pipeline framing), [Redbox Interiors](https://www.instagram.com/redbox_interiors/) (regional interior execution), [Visme Brand Fonts](https://visme.co/blog/brand-fonts/) (Creator/Architect font personality), and [360° Tour Prototype](https://strong-dodol-2aa1be.netlify.app/) (panorama viewer).

## 2. Color Palette (`tokens.css`)

| Token | Value | Role |
|---|---|---|
| `--bg` | `#F7F5F2` | Travertine Limestone Canvas (light surface) |
| `--fg` | `#141414` | Deep Obsidian Charcoal (primary text & dark ink) |
| `--mid` | `#7A756D` | Warm Architectural Slate (secondary text — verify `>= 4.5:1` contrast) |
| `--white` | `#FFFFFF` | Pure White Surface |
| `--border` | `#E0DDD8` | Stone Masonry Grout |
| `--gold` | `#F5A800` | Signature Crayola Architectural Amber |
| `--gold-glow` | `rgba(245, 168, 0, 0.45)` | Accent glow / focus halo |
| `--dark-stage` | `#0E0E0E` | Cinematic kiosk & stage black |
| `--dark-card` | `#161616` | Dark card surface |
| `--dark-border` | `rgba(255, 255, 255, 0.1)` | Subtle dark divider |
| `--surface-obsidian` | `#0C0C0C` | Deepest panel backdrop |
| `--surface-elevated` | `#111111` | Elevated dark container |
| `--surface-card` | `#181818` | Dark interactive card |
| `--whatsapp` | `#25D366` | Third-party WhatsApp brand action |
| `--whatsapp-hover` | `#20BD5A` | WhatsApp hover state |

### Radii, Elevation & Stacking Tokens (`v1.x`)
- **Radii:** `--radius-xs` (`4px`), `--radius-sm` (`8px`), `--radius-md` (`12px`), `--radius-lg` (`16px`), `--radius-pill` (`9999px`).
- **Shadows:** `--shadow-card`, `--shadow-dialog`, `--shadow-cta`.
- **Z-Index:** `--z-bg` (`0`), `--z-base` (`1`), `--z-header` (`100`), `--z-drawer` (`200`), `--z-modal` (`300`), `--z-widget` (`400`).

## 3. Typography & Fluid Type Scale

Four self-hosted `.woff2` families (`fonts.css` — never load external Google Fonts CDN):
- `--font-display`: `'Space Grotesk'` (monumental headlines)
- `--font-display-refined`: `'Plus Jakarta Sans'` (refined display)
- `--font-body`: `'Inter'` (editorial body & UI)
- `--font-mono`: `'Space Mono'` (eyebrows, chips, technical metadata)

| Token | Value | Usage |
|---|---|---|
| `--text-micro` | `0.62rem` | Micro tags & small badges |
| `--text-badge` | `0.68rem` | Technical spec badges |
| `--text-xs` | `0.75rem` | Eyebrows, mono chips, button tags |
| `--text-sm` | `0.85rem` | Sub-captions & meta |
| `--text-base` | `1.00rem` | Standard body copy |
| `--text-md` | `clamp(1.05rem, 1.35vw, 1.25rem)` | Lead paragraph intros |
| `--text-lg` | `1.50rem` | Card titles & sub-headings |
| `--text-xl` | `clamp(1.8rem, 2.5vw, 2.4rem)` | Medium section headings |
| `--text-2xl` | `clamp(2.2rem, 4.2vw, 3.8rem)` | Hero statement & sub-hero |
| `--text-3xl` | `clamp(2.8rem, 6.5vw, 5.5rem)` | Primary section headlines |
| `--text-hero` | `clamp(3.6rem, 9.5vw, 7.8rem)` | Monumental page title |

- **Line heights:** `--leading-none` (`0.92`), `--leading-tight` (`1.05`), `--leading-snug` (`1.25`), `--leading-normal` (`1.50`), `--leading-relaxed` (`1.70`).
- **Tracking:** `--tracking-tighter` (`-0.03em`) through `--tracking-widest` (`0.22em`).

## 4. Spacing Grid & Layout

| Token | Value | Px | Notes |
|---|---|---|---|
| `--space-1` | `0.25rem` | `4px` | Micro step |
| `--space-2` | `0.50rem` | `8px` | Base 8pt unit |
| `--space-3` | `0.75rem` | `12px` | Compact gap |
| `--space-4` | `1.00rem` | `16px` | Standard gap |
| `--space-6` | `1.50rem` | `24px` | Group gap |
| `--space-8` | `2.00rem` | `32px` | Section inner |
| `--space-12` | `3.00rem` | `48px` | Section rhythm |
| `--space-16` | `4.50rem` | `72px` | *(audit naming vs. `64px`)* |
| `--space-24` | `7.00rem` | `112px` | *(audit naming vs. `96px`)* |

- **Container:** `--container-max: 1440px`
- **Gutter:** `--gutter: clamp(1.5rem, 5vw, 4.5rem)`

## 5. Breakpoints

| Token | Width | Pivot |
|---|---|---|
| `--bp-xs` | `480px` | Compact smartphones |
| `--bp-sm` | `640px` | Large smartphones & phablets |
| `--bp-md` | `768px` | Tablets portrait |
| `--bp-nav` | `900px` | Nav collapse & mobile grid pivot (convert floating overlays to in-flow panels) |
| `--bp-lg` | `1024px` | Landscape tablets & small laptops |
| `--bp-xl` | `1280px` | Standard desktop |
| `--bp-2xl` | `1440px` | Max container boundary |

## 6. Motion & Stacking Guardrails

- **Easing:** `--ease-out` (`cubic-bezier(0.25, 0.46, 0.45, 0.94)`), `--ease-in-out` (`cubic-bezier(0.76, 0, 0.24, 1)`), `--ease-spring` (`cubic-bezier(0.16, 1, 0.3, 1)`).
- **LCP visibility:** Above-the-fold `<h1>` and hero media must render at `opacity: 1` from `t = 0`.
- **Stacking safety:** Background layers inside opaque `#root`/`body`/`html` use `z-index: 0` (never `-1`); content tracks sit at `z-index >= 1`.

## 7. Known Drift Baseline (2026-12-26 Audit & `v1.x` Refactor)

- **Migrated (`v1.x`):** **304** canonical hex occurrences replaced with `var(--gold)`, `var(--whatsapp)`, `var(--whatsapp-hover)`, `var(--white)`, `var(--fg)`, `var(--surface-elevated)`, `var(--surface-card)`, and `var(--surface-obsidian)` across 18 SMACSS files.
- **Remaining incremental work:** Off-brand variants and raw `rem`/`px` spacing/type migrations.
- **Policy:** Do not add new hardcoded brand hexes or arbitrary `z-index` values in edited CSS modules. Migrate remaining drift incrementally per [`todo.md`](todo.md).
