---
name: heavy-task-strategy
description: >-
  Use this skill whenever initiating large, computation-heavy, or multi-asset tasks
  (such as video transcoding, bulk 3D render processing, site-wide asset replacements, or deployments).
  Enforces upfront time estimation, 80% progress reclamation, local SSD source prioritization,
  fast parallel keyframe slicing, and comprehensive site-wide touchpoint auditing.
---

# Heavy Task Strategy & Execution Protocol

A standard operating procedure for executing heavy operations swiftly, reclaiming partial progress, and eliminating incomplete fixes.

## 1. Pre-Flight 4-Point Strategy Assessment
Before launching any computation-heavy or multi-step command:

1. **Estimate Time & Throughput**:
   - Calculate expected runtime before initiating (e.g., video duration / transcode speed).
   - If runtime exceeds 15 seconds, schedule as a background task with clean log reporting.
2. **Reclaim Prior Progress (The 80% Rule)**:
   - Check if previous tasks, scratch directories, or git commits already solved sub-problems.
   - Never re-encode or re-probe assets from scratch if clean intermediate slices or audio extracts already exist.
3. **Verify Local Fast Storage**:
   - Check `resources/` or local workspace SSD storage before reading from USB mounts (`/run/media/`), remote volumes, or network streams.
   - Reading from local SSD boosts I/O throughput by 5x–15x compared to external drives.
4. **Select Optimal Processing Algorithm**:
   - For video slicing: Use input-seeking (`-ss ... -to ...` placed *before* `-i`) for instantaneous keyframe positioning.
   - For image conversion: Use parallel multi-threading (`ThreadPoolExecutor` with 8–12 workers) instead of sequential loops.

---

## 2. Site-Wide Touchpoint Audit (Avoid the Sibling Consumer Mistake)
When an instruction requests modifying, replacing, or cleaning an asset (e.g., "remove logo from video" or "update banner image"):

1. **Search All References Across Codebase**:
   - Never assume an asset is only used in one place.
   - Run `grep -rn "<asset-name>" frontend-react/` to identify all components, modals, and route pages consuming the asset.
   - Example: A hero video replacement must update:
     - Background ambient reel (`hero-reel.mp4`)
     - Full walkthrough modal video (`full-walkthrough.mp4`)
     - Showcase project page video (`anthem-villa-walkthrough.mp4`)
     - Text tags referencing third-party studios (e.g., `AnthemShowcase.jsx`)
2. **Deploy Parity & Force-Upload Checklist**:
   - Ensure all updated heavy media assets are registered in `ALWAYS_FORCE_UPLOAD` in `sprint/deploy.py`.
   - Never rely on default size matching for media updates that share similar byte lengths.
3. **Mandatory Cache Invalidation**:
   - Always increment client cache busters (`?v=...`) on `<video>` and `<audio>` tags across all updated touchpoints.
