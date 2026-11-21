---
name: responsive-interactive-ui
description: >-
  Procedure and architectural design patterns for responsive interactive components
  (3D masterplans, spatial canvas pins, zone walkthroughs, and kiosk viewers).
  Enforces transforming desktop floating popups/overlays into in-flow sequential panels
  on tablet and mobile (< 900px), eliminating close-button traps, preventing multi-layer scroll
  conflicts, and decompressing nested padding across canonical breakpoints (--bp-nav, --bp-sm, --bp-xs).
---

# Responsive Interactive UI & Spatial Canvas Protocol

Standard operating procedure for architecting interactive architectural tools, spatial maps, and product showcases that scale seamlessly from 4K studio displays down to compact smartphones without modal traps, canvas obstruction, or layout collapse.

---

## 1. Core Paradigm: Desktop Side-Drawer to Mobile Sequential Flow
> **The Golden Invariant**: What functions as an absolute floating popup on desktop MUST NEVER behave as an absolute overlay on tablet/mobile screens.

### Desktop (>= 901px / `--bp-nav`):
- **Side-by-Side Spatial Context**: Floating side card or drawer (`position: absolute; right: 1.5rem; width: 380-420px;`) allows the visitor to see 70%+ of the master layout while inspecting zone details.

### Tablet & Mobile (<= 900px down to `--bp-xs`):
- **In-Flow Sequential Architecture**: Never overlay a bottom sheet or floating modal over the interactive canvas.
- Transform the drawer into an **in-flow sequential card** sitting directly below the canvas (`position: relative; width: 100%;` or in natural document flow):
  1. **Top**: Interactive Canvas & Spatial Pins (100% visible, unobstructed, pinch-to-zoom/pan friendly).
  2. **Middle**: Persistent Quick Selector Pills / Navigation Bar.
  3. **Bottom**: Selected Zone Details & Visual Stage (cleanly in-flow, zero modal trapping, close button optional since tapping any pin/pill seamlessly updates the card).

---

## 2. Breakpoint Continuity & Anti-Collapse Invariants

When transitioning components from desktop row to mobile column:

| Viewport Range | Breakpoint Token | Architectural Rule |
| :--- | :--- | :--- |
| **> 900px** | `--bp-xl` / `--bp-lg` | Row split-screen / Absolute side drawer (`width: 390px`). |
| **900px to 641px** | `--bp-nav` to `--bp-md` | Stack header column. **Reset `flex-basis` to prevent height voids**. In-flow zone details panel below canvas. |
| **640px to 481px** | `--bp-sm` | Relax stage padding to `1rem`. Full-width touch-target buttons (`flex: 1`). Prevent overlay text collisions. |
| **<= 480px** | `--bp-xs` | Outer `.container` padding reduced to `0.75rem`. Image captions & angle switchers placed **completely below image** (`position: static`). |

### Flex Basis Axis Flip Invariant:
When switching a container from `flex-direction: row` to `flex-direction: column`:
- **Always reset `flex-basis`**: Any `flex: 1 1 <length>` (e.g. `500px`) sets **height** in column mode.
- Explicitly declare:
  ```css
  @media (max-width: 900px) {
    .container-header {
      flex-direction: column;
      align-items: flex-start;
      justify-content: flex-start;
      height: auto;
      min-height: auto;
    }
    .header-title-block {
      flex: 0 0 auto;
      width: 100%;
      max-width: 100%;
    }
  }
  ```

---

## 3. Anti-Squeeze Padding Hierarchy

Never stack full desktop padding inside nested cards on mobile:
1. **Level 1 (Page Container)**: `padding: 0 5vw` at desktop -> `0.75rem` (`12px`) on `--bp-xs`.
2. **Level 2 (Interactive Outer Card)**: `margin: 3.5rem auto` at desktop -> `1.25rem auto 2.5rem` on mobile.
3. **Level 3 (Inner Stage Frame)**: `padding: 2.5rem` at desktop -> `0.5rem` on mobile (never maintain 40px padding on a 375px screen).
4. **Level 4 (Content Drawer)**: `padding: 2rem` at desktop -> `1rem` on mobile.

---

## 4. Verification & Audit Checklist
Before submitting any interactive responsive task:
- [ ] Test at **933px–899px** (`--bp-nav` boundary): Verify no 500px black height void between title and buttons.
- [ ] Test at **768px–700px** (`--bp-md` boundary): Verify interactive canvas is NOT covered by an overlay and all close/pin buttons are fully reachable.
- [ ] Test at **640px** (`--bp-sm` boundary): Verify view toggle buttons and mode switchers span touch targets (`min-height: 44px`).
- [ ] Test at **375px** (`--bp-xs` / iPhone SE): Verify all overlays are `position: static` below media assets and total card width exceeds 320px without side-squeeze.
