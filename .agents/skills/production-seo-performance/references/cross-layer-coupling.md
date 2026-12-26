# Cross-Layer Coupling Reference Patterns

Detailed implementation patterns and post-deploy verification commands backing Gate 5 and the Cross-Layer Coupling Matrix in [`SKILL.md`](../SKILL.md).

---

## 1. Stacking Contexts & Zero-FOUC Parity

- **No Negative Background Z-Index Inside Opaque Roots:** When critical inline CSS paints an opaque `background` on `html`, `body`, or `#root`, CSS Painting Order places `z-index: -1` descendants *behind* that opaque background. Keep full-bleed background wrappers at `z-index: 0`, overlays at `z-index: 1..3`, and foreground content tracks at `z-index >= 5`.
- **Small Stylesheet Rule (`< 35 KiB` compressed):** Do not use `media="print"` CSS deferral on multi-route SPAs unless *every* entry route (home, detail pages, off-canvas navigation drawers, modal panels) has 1:1 geometry/visibility coverage in `#critical-css`. Below `~35 KiB` compressed, a synchronous `<link rel="stylesheet">` avoids FOUC with minimal critical-path cost (`~70–90 ms` vs. visible drawer flashes).
- **Prevent Eager `<img>` `alt` Flashes:** Apply `color: transparent;` (or `font-size: 0;` fallback where safe) on eager header logos and hero posters so delayed raster decoding never renders raw `alt` text over dark canvases.

---

## 2. Dual-Layer Responsive LCP & Desktop vs. Mobile Network Trees

Chromium may skip `100vw × 100vh` background-like images when scoring LCP and select an above-the-fold brand logo `<img>` instead—or switch dynamically between desktop and mobile candidates. Both surfaces must therefore be fast:

```html
<!-- 1. Responsive hero LCP preload + element -->
<link
  rel="preload"
  as="image"
  href="/hero-poster.webp"
  imagesrcset="/hero-poster-mobile.webp 960w, /hero-poster.webp 1920w"
  imagesizes="100vw"
  type="image/webp"
  fetchpriority="high"
/>

<!-- 2. Retina 2x WebP brand logo preload (avoid oversized multi-hundred-pixel PNGs) -->
<link
  rel="preload"
  as="image"
  href="/logo.webp"
  type="image/webp"
  fetchpriority="high"
/>

<!-- 3. Preload ONLY weights actually used in the initial viewport (e.g., 400 + 700) -->
<link rel="preload" as="font" href="/fonts/display-400.woff2" type="font/woff2" crossorigin />
<link rel="preload" as="font" href="/fonts/mono-400.woff2" type="font/woff2" crossorigin />
<link rel="preload" as="font" href="/fonts/mono-700.woff2" type="font/woff2" crossorigin />
```

- **Font Weight Consolidation (Critical on Mobile Slow 4G):** Each extra CSS-discovered font weight (`300`, `500`, `600`) creates an independent network dependency leaf chained behind HTML -> CSS -> WOFF2 (`> 5 s` latency on Slow 4G). Map initial-viewport CSS `font-weight` rules exclusively to your preloaded weights (`400`, `700`) and reserve synthetic/medium weights (`font-weight: 500`) only if the corresponding `.woff2` is unnecessary or preloaded.
- **Keep Above-the-Fold Typography Static:** Never start above-the-fold `<h1>` elements or LCP posters at `opacity: 0` and animate them in via JavaScript; Chromium resets LCP timestamps to when the final painted state settles.

---

## 3. Scroll-Intent Animations & Zero Forced Reflows

`requestIdleCallback(fn, { timeout: 2500 })` runs on the **first idle frame** (`~50 ms`), *not* at `timeout`—pulling heavy scroll animation chunks and forced DOM geometry reads directly into initial Lighthouse audits.

```javascript
// ✔ Correct: Trigger scroll libraries only on genuine user navigation/scroll intent
function scheduleScrollEngine(init) {
  let started = false;
  const start = () => {
    if (started) return;
    started = true;
    window.removeEventListener('scroll', start, true);
    window.removeEventListener('wheel', start, true);
    window.removeEventListener('touchmove', start, true);
    init();
  };

  if (window.scrollY > 10) {
    start();
    return () => {};
  }

  window.addEventListener('scroll', start, { passive: true, capture: true, once: true });
  window.addEventListener('wheel', start, { passive: true, capture: true, once: true });
  window.addEventListener('touchmove', start, { passive: true, capture: true, once: true });
  return () => {
    window.removeEventListener('scroll', start, true);
    window.removeEventListener('wheel', start, true);
    window.removeEventListener('touchmove', start, true);
  };
}

// ✔ Correct: Batch layout reads BEFORE style/animation writes to avoid forced synchronous reflow
const elements = Array.from(document.querySelectorAll('.reveal-target'));
const initialRects = elements.map((el) => el.getBoundingClientRect().top);
const vh = window.innerHeight;
elements.forEach((el, idx) => {
  if (initialRects[idx] < vh * 0.92) {
    el.dataset.visible = 'true'; // write phase separated from read phase
  }
});
```

---

## 4. Bundler Chunk Isolation & Verification

Rollup/Rolldown `manualChunks` assigns CJS interop helpers to the *first* matching group encountered in the module graph. Always match core framework runtimes first and return `undefined` for dynamically imported libraries so lazy chunks never get statically imported from synchronous `vendor` bundles:

```javascript
manualChunks(id) {
  if (!id.includes('node_modules')) return undefined;
  // 1. Core runtime packages FIRST so shared CJS helpers anchor here
  if (/[\\/]node_modules[\\/](react|react-dom|react-router|scheduler)[\\/]/.test(id)) {
    return 'vendor-react';
  }
  // 2. Leave dynamically imported heavy libs (animation, video players, 3D, analytics)
  //    ungrouped so Rollup/Rolldown isolates them in async chunks with zero vendor edges
  if (/[\\/]node_modules[\\/](gsap|hls\.js|three|posthog-js)[\\/]/.test(id)) {
    return undefined;
  }
  return 'vendor';
}
```

Verify post-build chunk headers before deploying:

```bash
head -c 220 dist/assets/vendor-*.js
# Confirm NO static `import ... from "./gsap-..."` or "./hls-..." appears here
```

---

## 5. Single-Pass Apache Compression, Cache & `.well-known` Routing

Never stack `.gz` pre-compression `RewriteRule` + `ForceType` alongside active `mod_deflate` filters (`AddOutputFilterByType DEFLATE`). Either use native `mod_deflate` / edge compression OR serve `.gz` with `SetEnv no-gzip 1` explicitly attached to `.gz` responses. Also whitelist `^\.well-known/` before generic dotfile blocks, and ensure trailing `gz` rules cannot match rewritten `.html` paths:

```apache
RewriteEngine On

# 1. Explicit allow for well-known manifests (e.g. /.well-known/ard.json) BEFORE dotfile deny
RewriteRule ^\.well-known/ - [L]

# 2. Block other hidden dotfiles
RewriteRule (^|/)\. - [F,L]

# 3. Ensure JSON MIME type
AddType application/json .json

# 4. Single-pass server compression (do NOT mix with .gz RewriteRule/ForceType without no-gzip)
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/plain text/css application/javascript application/json image/svg+xml
</IfModule>

# 5. HTML revalidation vs. hashed asset immutability (exclude gz/html cleanly)
<FilesMatch "\.(html|htm)$">
  Header set Cache-Control "no-cache, no-store, must-revalidate, max-age=0"
</FilesMatch>
<FilesMatch "\.(woff2|webp|avif|png|jpg|jpeg|svg|js|css)$">
  Header set Cache-Control "public, max-age=31536000, immutable"
</FilesMatch>
```

---

## 6. Post-Deploy Live HTTP & Browser Resilience Checks

1. **Single-Pass Compression & Header Check (catch double-gzip immediately):**
   ```bash
   curl -Is -H "Accept-Encoding: gzip, deflate" https://example.com/
   # Expect single `Content-Encoding: gzip` (or `br`) and `Cache-Control: no-cache, no-store...`

   curl -s --compressed https://example.com/ | head -n 1
   # Expect literal `<!doctype html>` — NOT binary octets
   ```
2. **AI Manifest Endpoint Check:**
   ```bash
   curl -Is https://example.com/.well-known/ard.json
   # Expect HTTP 200 and `Content-Type: application/json` (never `text/html` SPA fallback)
   ```
3. **Browser Audio/Media Resilience:** Clamp time-based `requestAnimationFrame` volume fades with `Math.min(1, Math.max(0, ...))` so sub-millisecond `rAF` clock skew (`elapsed < 0`) never raises `IndexSizeError` in Firefox/Gecko, and defer `media.currentTime` seeks until after `play()` resolves with `Number.isFinite(media.duration)`.
