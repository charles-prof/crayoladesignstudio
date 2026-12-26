# EXPERIENCE.md — Crayola Design Studio Responsive & Interaction Contract

Defines how the portfolio behaves across viewports, media layers, interactive drawers, and motion states.
Visual tokens live in [`DESIGN.md`](DESIGN.md) and [`frontend-react/src/styles/theme/tokens.css`](frontend-react/src/styles/theme/tokens.css).

## 1. Responsive Breakpoints & Layout Behavior

| Token | Width | Behavior |
|---|---|---|
| `--bp-2xl` | `1440px` | Max container width (`--container-max`). Content centers with fluid `--gutter`. |
| `--bp-xl` | `1280px` | Standard desktop workstations; multi-column showcase grids and floating spatial callouts active. |
| `--bp-lg` | `1024px` | Landscape tablets; tighten horizontal padding without stacking primary showcase media. |
| `--bp-nav` | `900px` | **Primary pivot.** Desktop nav collapses to mobile menu; floating popups/overlays inside 3D masterplans, zone walkthroughs, and kiosk viewers transform into **in-flow sequential panels** below the visual canvas (no close-button traps or nested scroll conflicts). |
| `--bp-md` | `768px` | Tablet portrait; secondary two-column editorial grids collapse to single column. |
| `--bp-sm` | `640px` | Large smartphones; decompress nested card padding and stack action button rows cleanly. |
| `--bp-xs` | `480px` | Compact smartphones; minimum touch target `44px × 44px`, full-width CTAs where appropriate. |

## 2. Hero Media & Above-the-Fold Rules

- **Zero FOUC & instant LCP:** Above-the-fold `<h1>` and hero media render at `opacity: 1` from `t = 0`. Never gate initial hero visibility behind JS hydration or scroll observers.
- **Explicit dimensions:** Every `<img>` declares `width`, `height`, and descriptive `alt` text to prevent CLS.
- **Video:** Dual-resolution HLS video streams with poster fallback. Large raw `.mp4` files stay gitignored.
- **360° panoramas:** Photo Sphere Viewer containers reserve explicit aspect ratios before script initialization.

## 3. Interactive Drawers, Overlays & Widgets

- **Desktop (`>= 900px`):** Floating drawers, lightbox modals, and spatial pin popovers sit above content using `--z-drawer` (`200`), `--z-modal` (`300`), and `--z-widget` (`400`).
- **Mobile (`< 900px`):** Spatial info panels render in normal document flow directly underneath the interactive canvas so users scroll naturally once instead of fighting inner scrollbars.
- **WhatsApp widget:** Always reachable via `--z-widget`, using `--whatsapp` (`#25D366`) / `--whatsapp-hover` (`#20BD5A`). Keeps location labels minimal (`Bangalore · Trichy`).
- **Keyboard & dismiss safety:** Every modal/drawer supports Escape dismissal and restores focus cleanly.

## 4. Motion Guidelines

- **Easing curves:** `--ease-out` (`cubic-bezier(0.25, 0.46, 0.45, 0.94)`) for entrances, `--ease-in-out` (`cubic-bezier(0.76, 0, 0.24, 1)`) for structural transitions, `--ease-spring` (`cubic-bezier(0.16, 1, 0.3, 1)`) for tactile interactive panels.
- **Subtlety over spectacle:** Architectural restraint — crisp fades and short translates rather than bouncy or distracting loops.
- **Reduced motion:** Respect user preferences (`prefers-reduced-motion: reduce`) on any continuous animations.

## 5. Stacking Context Safety

- Background layers inside opaque `#root`, `body`, or `html` always use **`--z-bg: 0`** — **never `z-index: -1`** (prevents black-screen regressions behind opaque ancestors).
- Content tracks sit at `--z-base: 1` or higher; fixed chrome uses `--z-header: 100`.
