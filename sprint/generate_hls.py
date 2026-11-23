#!/usr/bin/env python3
"""
generate_hls.py — Dual-Resolution Adaptive HLS Pipeline for Hero Cinematic Reel
Encodes input MP4 into dual-stream HLS (1080p Desktop + 720p Mobile) with 3s segments
and master.m3u8 playlist for ultra-fast, zero-initial-payload adaptive streaming.
"""

import os
import sys
import subprocess
from pathlib import Path

BASE_DIR = Path(__file__).parent.parent
INPUT_VIDEO = BASE_DIR / "frontend-react" / "public" / "hero-reel.mp4"
OUTPUT_DIR = BASE_DIR / "frontend-react" / "public" / "hero-stream"

def run_cmd(cmd):
    print(f"\n[EXEC] {' '.join(cmd)}")
    subprocess.check_call(cmd)

def main():
    if not INPUT_VIDEO.exists():
        print(f"Error: {INPUT_VIDEO} does not exist", file=sys.stderr)
        sys.exit(1)

    duration = 60 # 60 seconds of pristine non-repeating 3D walkthrough for hero loop
    if len(sys.argv) > 1 and sys.argv[1].isdigit():
        duration = int(sys.argv[1])

    dir_1080p = OUTPUT_DIR / "1080p"
    dir_720p = OUTPUT_DIR / "720p"

    dir_1080p.mkdir(parents=True, exist_ok=True)
    dir_720p.mkdir(parents=True, exist_ok=True)

    print(f"🎬 Generating Dual-Resolution HLS Stream (Duration: {duration}s)...")
    print(f"  Target 1: {dir_1080p} (1080p @ 2400k)")
    print(f"  Target 2: {dir_720p} (720p @ 1100k)")

    # 1. Generate 1080p HLS Stream (Desktop)
    cmd_1080p = [
        "ffmpeg", "-y",
        "-i", str(INPUT_VIDEO),
        "-t", str(duration),
        "-an", # Strip audio track to save bandwidth; audio is handled via ambient audio player
        "-c:v", "libx264",
        "-preset", "veryfast",
        "-b:v", "2400k",
        "-maxrate", "2700k",
        "-bufsize", "4800k",
        "-g", "75",
        "-keyint_min", "75",
        "-sc_threshold", "0",
        "-hls_time", "3",
        "-hls_playlist_type", "vod",
        "-hls_segment_filename", str(dir_1080p / "seg_%03d.ts"),
        str(dir_1080p / "index.m3u8")
    ]
    run_cmd(cmd_1080p)

    # 2. Generate 720p HLS Stream (Mobile)
    cmd_720p = [
        "ffmpeg", "-y",
        "-i", str(INPUT_VIDEO),
        "-t", str(duration),
        "-an",
        "-vf", "scale=1280:720",
        "-c:v", "libx264",
        "-preset", "veryfast",
        "-b:v", "1100k",
        "-maxrate", "1300k",
        "-bufsize", "2200k",
        "-g", "75",
        "-keyint_min", "75",
        "-sc_threshold", "0",
        "-hls_time", "3",
        "-hls_playlist_type", "vod",
        "-hls_segment_filename", str(dir_720p / "seg_%03d.ts"),
        str(dir_720p / "index.m3u8")
    ]
    run_cmd(cmd_720p)

    # 3. Create Master M3U8 Playlist
    master_content = """#EXTM3U
#EXT-X-VERSION:3

#EXT-X-STREAM-INF:BANDWIDTH=2700000,RESOLUTION=1920x1080,NAME="1080p"
1080p/index.m3u8

#EXT-X-STREAM-INF:BANDWIDTH=1300000,RESOLUTION=1280x720,NAME="720p"
720p/index.m3u8
"""
    (OUTPUT_DIR / "master.m3u8").write_text(master_content, encoding="utf-8")
    print(f"\n✅ Created master playlist: {OUTPUT_DIR / 'master.m3u8'}")

    seg_1080p_0 = dir_1080p / "seg_000.ts"
    seg_720p_0 = dir_720p / "seg_000.ts"
    if seg_1080p_0.exists():
        print(f"  Initial 1080p Segment Size: {seg_1080p_0.stat().st_size / 1024:.1f} KB")
    if seg_720p_0.exists():
        print(f"  Initial 720p Segment Size:  {seg_720p_0.stat().st_size / 1024:.1f} KB")

if __name__ == "__main__":
    main()
