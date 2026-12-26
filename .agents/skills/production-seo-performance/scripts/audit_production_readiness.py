#!/usr/bin/env python3
"""
audit_production_readiness.py — Production SEO & Web Performance Auditor
Verifies technical SEO health, staging noindex guards, font self-hosting,
and Core Web Vitals (CLS) media reservation.

Run:
  python3 scripts/audit_production_readiness.py --path /path/to/project
"""

import os
import re
import sys
import json
import argparse
from pathlib import Path

# Terminal formatting
PASS = '\033[92m✔\033[0m'
FAIL = '\033[91m✘\033[0m'
WARN = '\033[93m⚠\033[0m'
BOLD = '\033[1m'
RESET = '\033[0m'


class AuditContext:
    def __init__(self, root_path: Path, verbose: bool = False):
        self.root = root_path.resolve()
        self.verbose = verbose
        self.failures = []
        self.warnings = []
        self.passed_count = 0

    def record_check(self, label: str, passed: bool, detail: str = "", fatal: bool = True):
        if passed:
            self.passed_count += 1
            print(f"  {PASS}  {label}")
        else:
            marker = FAIL if fatal else WARN
            print(f"  {marker}  {label}")
            if detail:
                print(f"       {detail}")
            if fatal:
                self.failures.append(label)
            else:
                self.warnings.append(label)


def check_staging_guard(ctx: AuditContext):
    """Gate 1: Verify staging/dev environments have noindex/nofollow logic."""
    print(f"\n{BOLD}[1] Staging Environment Guard (Indexation Protection){RESET}")
    found_staging_guard = False

    search_exts = {".php", ".html", ".js", ".ts", ".py"}
    for root, _, files in os.walk(ctx.root):
        if any(part in root for part in [".git", "node_modules", "vendor"]):
            continue
        for f in files:
            p = Path(root) / f
            if p.suffix in search_exts:
                try:
                    content = p.read_text(encoding="utf-8", errors="ignore")
                    if "noindex" in content and ("staging" in content.lower() or "chithramaya_is_staging" in content or "is_staging" in content.lower()):
                        found_staging_guard = True
                        if ctx.verbose:
                            print(f"       Found staging guard in: {p.relative_to(ctx.root)}")
                        break
                except Exception:
                    pass
        if found_staging_guard:
            break

    ctx.record_check(
        "Priority-0 Staging Noindex Guard detected",
        found_staging_guard,
        detail="No staging noindex/nofollow check found. Non-production hosts must inject noindex meta tags.",
        fatal=True
    )


def check_font_leaks(ctx: AuditContext):
    """Gate 2: Verify zero third-party font CDN requests (Google Fonts, etc.)."""
    print(f"\n{BOLD}[2] Font Pipeline & Self-Hosting (Zero Third-Party Leaks){RESET}")
    font_cdn_patterns = [
        re.compile(r"fonts\.googleapis\.com", re.IGNORECASE),
        re.compile(r"fonts\.gstatic\.com", re.IGNORECASE),
        re.compile(r"use\.typekit\.net", re.IGNORECASE),
        re.compile(r"@import\s+url\([\'\"]?https?://", re.IGNORECASE)
    ]

    leaks = []
    text_exts = {".css", ".scss", ".php", ".html", ".js", ".ts"}

    for root, _, files in os.walk(ctx.root):
        if any(part in root for part in [".git", "node_modules", "vendor"]):
            continue
        for f in files:
            p = Path(root) / f
            if p.suffix in text_exts:
                try:
                    content = p.read_text(encoding="utf-8", errors="ignore")
                    for pattern in font_cdn_patterns:
                        match = pattern.search(content)
                        if match:
                            leaks.append(f"{p.relative_to(ctx.root)}: {match.group(0)}")
                            break
                except Exception:
                    pass

    ctx.record_check(
        "Zero external font CDN calls (100% self-hosted requirement)",
        len(leaks) == 0,
        detail=f"Detected external font leak(s):\n       " + "\n       ".join(leaks[:5]),
        fatal=True
    )


def check_local_woff2_fonts(ctx: AuditContext):
    """Gate 2 (Sub-check): Verify local .woff2 font assets exist."""
    woff2_files = list(ctx.root.glob("**/*.woff2"))
    has_local_fonts = len(woff2_files) > 0

    ctx.record_check(
        f"Local .woff2 font assets present ({len(woff2_files)} font files found)",
        has_local_fonts,
        detail="No local .woff2 files found in repository. Production fonts should be self-hosted.",
        fatal=False
    )


def check_schema_structured_data(ctx: AuditContext):
    """Gate 1 (Sub-check): Verify Schema.org Knowledge Graph structured data."""
    print(f"\n{BOLD}[3] Schema.org Structured Data & Entity Graph{RESET}")
    has_schema = False
    has_graph = False

    search_exts = {".php", ".html", ".js", ".ts", ".json"}
    for root, _, files in os.walk(ctx.root):
        if any(part in root for part in [".git", "node_modules", "vendor"]):
            continue
        for f in files:
            p = Path(root) / f
            if p.suffix in search_exts:
                try:
                    content = p.read_text(encoding="utf-8", errors="ignore")
                    if "schema.org" in content.lower():
                        has_schema = True
                        if "@graph" in content or "'@graph'" in content or '"@graph"' in content:
                            has_graph = True
                            break
                except Exception:
                    pass
        if has_graph:
            break

    ctx.record_check(
        "Schema.org structured data declarations present",
        has_schema,
        detail="No Schema.org structured data detected. Essential for rich search snippets.",
        fatal=True
    )
    ctx.record_check(
        "Interconnected Schema.org Knowledge Graph (@graph) implemented",
        has_graph,
        detail="Schema is not organized as an interconnected @graph array linking entities.",
        fatal=False
    )


def check_media_layout_stability(ctx: AuditContext):
    """Gate 3: Verify <img> elements declare dimensions to prevent CLS."""
    print(f"\n{BOLD}[4] Media Stability & Cumulative Layout Shift (CLS Guard){RESET}")
    missing_dims = []

    img_tag_pattern = re.compile(r"<img\s+([^>]+)>", re.IGNORECASE)
    search_exts = {".php", ".html"}

    for root, _, files in os.walk(ctx.root):
        if any(part in root for part in [".git", "node_modules", "vendor"]):
            continue
        for f in files:
            p = Path(root) / f
            if p.suffix in search_exts:
                try:
                    content = p.read_text(encoding="utf-8", errors="ignore")
                    for match in img_tag_pattern.finditer(content):
                        tag_attrs = match.group(1)
                        # Check for width and height or aspect-ratio
                        has_width = "width=" in tag_attrs.lower() or "width:" in tag_attrs.lower()
                        has_height = "height=" in tag_attrs.lower() or "height:" in tag_attrs.lower()
                        has_aspect = "aspect-ratio" in tag_attrs.lower()
                        has_alt = "alt=" in tag_attrs.lower()

                        if not ((has_width and has_height) or has_aspect):
                            missing_dims.append(f"{p.relative_to(ctx.root)}: <img {tag_attrs[:40]}...>")
                            if len(missing_dims) >= 5:
                                break
                except Exception:
                    pass
        if len(missing_dims) >= 5:
            break

    ctx.record_check(
        "Image elements reserve intrinsic dimensions / aspect-ratio (CLS < 0.1)",
        len(missing_dims) == 0,
        detail=f"Found image(s) lacking explicit width/height/aspect-ratio:\n       " + "\n       ".join(missing_dims),
        fatal=False
    )


SKIP_SOURCE_DIRS = {".git", "node_modules", "vendor", "dist", "build", ".next"}
HEAVY_LAZY_CHUNK_PATTERN = re.compile(
    r'(?:^|[;,\n}])\s*import(?:\s+[\w*{}\s,$]+\s+from\s*|\s*)["\']\./[^"\']*(?:gsap|scrolltrigger|hls|three|posthog|lottie)[^"\']*["\']',
    re.IGNORECASE,
)


def _iter_source_files(root: Path, filenames=None, exts=None):
    """Yield source files under root while skipping build and vendor directories."""
    for cur_root, dirs, files in os.walk(root):
        dirs[:] = [d for d in dirs if d not in SKIP_SOURCE_DIRS]
        for fname in files:
            if filenames is not None and fname not in filenames:
                continue
            p = Path(cur_root) / fname
            if exts is not None and p.suffix.lower() not in exts:
                continue
            yield p


def _check_htaccess_compression(ctx: AuditContext, htaccess_files):
    """Verify single-pass HTTP compression and safe HTML cache-control rules."""
    issues = []
    filesmatch_re = re.compile(r'<FilesMatch\s+["\']?([^"\'>\s]+)["\']?[^>]*>(.*?)</FilesMatch>', re.IGNORECASE | re.DOTALL)

    for hf in htaccess_files:
        text = hf.read_text(encoding="utf-8", errors="ignore")
        rel = hf.relative_to(ctx.root)

        has_deflate = bool(re.search(r'AddOutputFilterByType\s+DEFLATE', text, re.IGNORECASE))
        has_gz_rewrite = bool(
            re.search(r'RewriteRule[^\n]*\.gz\b', text, re.IGNORECASE)
            or re.search(r'AddEncoding\s+(?:x-)?gzip', text, re.IGNORECASE)
        )
        disables_gzip = bool(re.search(r'no-gzip', text, re.IGNORECASE))
        if has_deflate and has_gz_rewrite and not disables_gzip:
            issues.append(f"{rel}: combines mod_deflate DEFLATE with .gz rules without no-gzip (double-gzip risk)")

        for match in filesmatch_re.finditer(text):
            pattern, block = match.group(1), match.group(2)
            if "immutable" in block.lower() and (re.search(r'\bgz\b', pattern, re.IGNORECASE) or "html" in pattern.lower()):
                issues.append(f"{rel}: immutable Cache-Control pattern '{pattern}' matches gz/html")

    ctx.record_check(
        "Single-pass HTTP compression & safe Cache-Control rules (no double-gzip / immutable HTML)",
        len(issues) == 0,
        detail="\n       ".join(issues),
        fatal=True,
    )


def _check_well_known_and_llms(ctx: AuditContext, htaccess_files):
    """Validate .well-known/*.json manifests, dotfile whitelisting, and llms.txt Markdown."""
    json_issues = []
    well_known_files = []

    for cur_root, dirs, files in os.walk(ctx.root):
        dirs[:] = [d for d in dirs if d not in SKIP_SOURCE_DIRS]
        cur_path = Path(cur_root)
        if cur_path.name == ".well-known":
            for fname in files:
                p = cur_path / fname
                well_known_files.append(p)
                if p.suffix.lower() == ".json":
                    try:
                        json.loads(p.read_text(encoding="utf-8"))
                    except Exception as exc:
                        json_issues.append(f"{p.relative_to(ctx.root)}: invalid JSON ({exc})")

    if well_known_files:
        for hf in htaccess_files:
            text = hf.read_text(encoding="utf-8", errors="ignore")
            rel = hf.relative_to(ctx.root)
            deny_match = re.search(r'RewriteRule\s+[^\n]*\(\^\|/\)\\\.[^\n]*\[[^\]]*F', text, re.IGNORECASE)
            if deny_match:
                allow_match = re.search(r'RewriteRule\s+[^\n]*\\?\.well-known[^\n]*-\s*\[[^\]]*L', text, re.IGNORECASE)
                if not allow_match or allow_match.start() > deny_match.start():
                    json_issues.append(f"{rel}: dotfile deny rule blocks /.well-known/ without an earlier allow rule")

    ctx.record_check(
        "Agent Discovery manifests (.well-known/*.json valid & unblocked by .htaccess)",
        len(json_issues) == 0,
        detail="\n       ".join(json_issues),
        fatal=True,
    )

    llms_files = list(_iter_source_files(ctx.root, filenames={"llms.txt"}))
    if llms_files:
        llms_issues = []
        for lf in llms_files:
            text = lf.read_text(encoding="utf-8", errors="ignore")
            rel = lf.relative_to(ctx.root)
            if not re.search(r'^\s*#\s+\S+', text, re.MULTILINE):
                llms_issues.append(f"{rel}: missing Markdown '# H1' heading")
            if not re.search(r'\[[^\]]+\]\(https?://[^)\s]+\)', text):
                llms_issues.append(f"{rel}: missing Markdown links [Title](https://...)")
        ctx.record_check(
            "Markdown llms.txt structure (# H1 + absolute links)",
            len(llms_issues) == 0,
            detail="\n       ".join(llms_issues),
            fatal=False,
        )


def _check_stacking_and_fouc(ctx: AuditContext):
    """Warn on negative z-index behind opaque roots, print-media CSS deferral, or hero opacity traps."""
    html_files = list(_iter_source_files(ctx.root, exts={".html"}))
    css_files = list(_iter_source_files(ctx.root, exts={".css"}))
    jsx_files = list(_iter_source_files(ctx.root, exts={".jsx", ".tsx", ".vue", ".svelte"}))

    opaque_root_re = re.compile(
        r'(?:html|body|#root|#app)[^{]*\{[^}]*background(?:-color)?:\s*(?:#[0-9a-fA-F]{3,8}|rgb\()',
        re.IGNORECASE | re.DOTALL,
    )
    has_opaque_root = any(
        opaque_root_re.search(p.read_text(encoding="utf-8", errors="ignore"))
        for p in html_files + css_files
    )

    neg_z_hits = []
    if has_opaque_root:
        for cf in css_files:
            text = cf.read_text(encoding="utf-8", errors="ignore")
            if re.search(r'z-index:\s*-[0-9]+', text):
                neg_z_hits.append(str(cf.relative_to(ctx.root)))

    ctx.record_check(
        "CSS stacking safety (no negative z-index behind opaque root background)",
        len(neg_z_hits) == 0,
        detail=f"Found negative z-index alongside opaque root background in: {', '.join(neg_z_hits)}",
        fatal=False,
    )

    fouc_risks = []
    has_head_html = False
    has_hero_preload = False
    for hf in html_files:
        text = hf.read_text(encoding="utf-8", errors="ignore")
        if "<head" not in text.lower():
            continue
        has_head_html = True
        rel = hf.relative_to(ctx.root)
        if re.search(r'<link[^>]+rel=["\']stylesheet["\'][^>]+media=["\']print["\']', text, re.IGNORECASE):
            fouc_risks.append(f"{rel}: uses media='print' async CSS deferral (high SPA FOUC risk)")
        if re.search(r'rel=["\']preload["\'][^>]+as=["\'](?:font|image)["\']', text, re.IGNORECASE):
            has_hero_preload = True
        if re.search(r'<h1[^>]+(?:opacity:\s*0\b|opacity-0\b)', text, re.IGNORECASE):
            fouc_risks.append(f"{rel}: <h1> starts with opacity 0 (LCP delay risk)")

    for jf in jsx_files:
        text = jf.read_text(encoding="utf-8", errors="ignore")
        if re.search(r'<h1[^>]+(?:opacity:\s*0\b|opacity-0\b)', text, re.IGNORECASE):
            fouc_risks.append(f"{jf.relative_to(ctx.root)}: <h1> starts with opacity 0 (LCP delay risk)")

    if has_head_html and not has_hero_preload:
        fouc_risks.append("HTML <head> lacks font or LCP image <link rel='preload'> hints")

    ctx.record_check(
        "Zero-FOUC CSS loading, hero preload hints & static above-the-fold typography",
        len(fouc_risks) == 0,
        detail="\n       ".join(fouc_risks),
        fatal=False,
    )


def _check_built_chunk_isolation(ctx: AuditContext):
    """If dist/assets or build/assets exists, verify vendor/entry chunks avoid static heavy lazy imports."""
    asset_dirs = [d for d in (ctx.root / "dist" / "assets", ctx.root / "build" / "assets") if d.is_dir()]
    if not asset_dirs:
        return

    leaks = []
    for adir in asset_dirs:
        for js_file in sorted(adir.glob("*.js")):
            if not (js_file.name.startswith("vendor") or js_file.name.startswith("index")):
                continue
            head_text = js_file.read_text(encoding="utf-8", errors="ignore")[:2048]
            match = HEAVY_LAZY_CHUNK_PATTERN.search(head_text)
            if match:
                leaks.append(f"{js_file.relative_to(ctx.root)}: static import -> {match.group(0).strip()}")

    ctx.record_check(
        "Built entry/vendor chunks isolate heavy lazy libraries (no static top-level edges)",
        len(leaks) == 0,
        detail="\n       ".join(leaks),
        fatal=False,
    )


def check_cross_layer_coupling(ctx: AuditContext):
    """Gate 5: Verify cross-layer compression, AI manifests, stacking/FOUC invariants & chunk boundaries."""
    print(f"\n{BOLD}[5] Cross-Layer Integrity & Agent Discoverability (Gate 5){RESET}")
    htaccess_files = list(_iter_source_files(ctx.root, filenames={".htaccess"}))
    _check_htaccess_compression(ctx, htaccess_files)
    _check_well_known_and_llms(ctx, htaccess_files)
    _check_stacking_and_fouc(ctx)
    _check_built_chunk_isolation(ctx)


def main():
    parser = argparse.ArgumentParser(description="Audit web project for Production SEO & Performance readiness.")
    parser.add_argument("--path", default=".", help="Path to project root directory (default: current directory)")
    parser.add_argument("--verbose", action="store_true", help="Print verbose scan details")
    args = parser.parse_args()

    project_path = Path(args.path)
    if not project_path.exists():
        print(f"Error: Path '{project_path}' does not exist.", file=sys.stderr)
        sys.exit(1)

    print(f"{BOLD}=== Production SEO & Performance Audit ==={RESET}")
    print(f"Target: {project_path.resolve()}\n")

    ctx = AuditContext(project_path, verbose=args.verbose)

    check_staging_guard(ctx)
    check_font_leaks(ctx)
    check_local_woff2_fonts(ctx)
    check_schema_structured_data(ctx)
    check_media_layout_stability(ctx)
    check_cross_layer_coupling(ctx)

    print(f"\n{BOLD}Audit Summary:{RESET}")
    print(f"  Passed Checks: {ctx.passed_count}")
    print(f"  Warnings:      {len(ctx.warnings)}")
    print(f"  Failures:      {len(ctx.failures)}")

    if ctx.failures:
        print(f"\n{FAIL} {BOLD}Audit FAILED: {len(ctx.failures)} fatal issue(s) must be resolved before release.{RESET}")
        sys.exit(1)
    else:
        print(f"\n{PASS} {BOLD}Audit PASSED: Project meets production SEO and performance standards.{RESET}")
        sys.exit(0)


if __name__ == "__main__":
    main()
