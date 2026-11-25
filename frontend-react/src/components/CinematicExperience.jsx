import { useState, useRef, useEffect } from 'react';

export default function CinematicExperience({ children }) {
  const container = useRef();
  const videoRef = useRef();
  const audioRef = useRef();
  const fadeRafRef = useRef(null);
  const [isPlayingAudio, setIsPlayingAudio] = useState(false);
  const [showFullModal, setShowFullModal] = useState(false);
  const [videoLoaded, setVideoLoaded] = useState(false);

  // Universal Adaptive HLS Stream Loader & Guaranteed Loop Engine
  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    let hlsInstance = null;
    let engineStarted = false;
    const hlsSource = '/hero-stream/master.m3u8';

    // Loop handler for HLS VOD playlist end
    const handleEnded = () => {
      video.currentTime = 0;
      video.play().catch(() => {});
    };
    video.addEventListener('ended', handleEnded);

    // Scroll-to-top playback resurrection: always ensure video is playing when at hero
    const handleScroll = () => {
      if (window.scrollY < 400 && video.paused && engineStarted) {
        video.play().catch(() => {});
      }
    };

    // Tab visibility recovery
    const handleVisibility = () => {
      if (document.visibilityState === 'visible' && window.scrollY < 600 && engineStarted) {
        video.play().catch(() => {});
      }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    document.addEventListener('visibilitychange', handleVisibility);

    const startHlsEngine = () => {
      if (engineStarted || !video) return;
      engineStarted = true;

      if (video.canPlayType('application/vnd.apple.mpegurl')) {
        // Native Apple HLS hardware pipeline (Safari on iOS & macOS)
        video.src = hlsSource;
        video.play().catch(() => {});
      } else {
        // Yielded on-demand hls.js for Chrome, Firefox, Edge, Android
        import('hls.js').then(({ default: Hls }) => {
          if (Hls.isSupported()) {
            hlsInstance = new Hls({
              capLevelToPlayerSize: true, // Automatically select 720p or 1080p based on screen bounds
              maxBufferLength: 4,         // Strict memory guard: buffer at most 1-2 segments (4s)
              maxMaxBufferLength: 6,
              maxBufferSize: 2 * 1024 * 1024,
              enableWorker: true,
              lowLatencyMode: false,
            });
            hlsInstance.loadSource(hlsSource);
            hlsInstance.attachMedia(video);
            hlsInstance.on(Hls.Events.MANIFEST_PARSED, () => {
              video.play().catch(() => {});
            });
            hlsInstance.on(Hls.Events.ERROR, (_, data) => {
              if (data.fatal) {
                video.src = '/hero-reel.mp4?v=20261120_v7';
                video.play().catch(() => {});
              }
            });
          } else {
            video.src = '/hero-reel.mp4?v=20261120_v7';
          }
        }).catch(() => {
          video.src = '/hero-reel.mp4?v=20261120_v7';
        });
      }
    };

    // User intent triggers: Start video immediately upon first mousemove, touch, scroll, or keydown
    const userIntentEvents = ['mousemove', 'scroll', 'touchstart', 'pointerdown', 'wheel', 'keydown'];
    const handleUserIntent = () => {
      userIntentEvents.forEach(evt => window.removeEventListener(evt, handleUserIntent));
      startHlsEngine();
    };
    userIntentEvents.forEach(evt => window.addEventListener(evt, handleUserIntent, { passive: true, once: true }));

    // Gentle 3.5s fallback so passive clients still get automatic playback without blocking initial LCP/TTI
    const fallbackTimer = setTimeout(startHlsEngine, 3500);

    return () => {
      clearTimeout(fallbackTimer);
      userIntentEvents.forEach(evt => window.removeEventListener(evt, handleUserIntent));
      video.removeEventListener('ended', handleEnded);
      window.removeEventListener('scroll', handleScroll);
      document.removeEventListener('visibilitychange', handleVisibility);
      if (hlsInstance) {
        hlsInstance.destroy();
      }
    };
  }, []);

  // Clamped native rAF audio fader (prevents Firefox IndexSizeError when rAF now < startTime)
  const fadeAudio = (targetVol, durationMs, onDone) => {
    const audio = audioRef.current;
    if (!audio) return;
    if (fadeRafRef.current) {
      cancelAnimationFrame(fadeRafRef.current);
      fadeRafRef.current = null;
    }
    const startVol = Math.max(0, Math.min(1, Number.isFinite(audio.volume) ? audio.volume : 0));
    const clampedTarget = Math.max(0, Math.min(1, targetVol));
    const startTime = performance.now();
    const step = (now) => {
      const elapsed = Math.max(0, now - startTime);
      const progress = Math.max(0, Math.min(elapsed / durationMs, 1));
      audio.volume = Math.max(0, Math.min(1, startVol + (clampedTarget - startVol) * progress));
      if (progress < 1) {
        fadeRafRef.current = requestAnimationFrame(step);
      } else {
        fadeRafRef.current = null;
        if (onDone) onDone();
      }
    };
    fadeRafRef.current = requestAnimationFrame(step);
  };

  // Toggle ambient audio
  const toggleAudio = () => {
    const audio = audioRef.current;
    if (!audio) return;
    if (isPlayingAudio) {
      fadeAudio(0, 800, () => {
        if (audioRef.current) {
          audioRef.current.pause();
          setIsPlayingAudio(false);
        }
      });
    } else {
      audio.volume = 0;
      audio.play().then(() => {
        if (videoRef.current && Number.isFinite(audio.duration) && audio.duration > 0) {
          try {
            audio.currentTime = videoRef.current.currentTime % audio.duration;
          } catch (_) {}
        }
        setIsPlayingAudio(true);
        fadeAudio(0.75, 1200);
      }).catch(err => {
        console.warn('Audio play error:', err);
      });
    }
  };

  // Re-sync ambient audio if video loops or seeks
  const handleTimeUpdate = () => {
    const audio = audioRef.current;
    const video = videoRef.current;
    if (isPlayingAudio && audio && video && audio.readyState >= 2 && Number.isFinite(audio.duration) && audio.duration > 0) {
      const targetTime = video.currentTime % audio.duration;
      const diff = Math.abs(audio.currentTime - targetTime);
      if (diff > 0.5) {
        try {
          audio.currentTime = targetTime;
        } catch (_) {}
      }
    }
  };

  // Pause ambient audio when opening full tour modal
  useEffect(() => {
    if (showFullModal && audioRef.current && isPlayingAudio) {
      audioRef.current.pause();
    } else if (!showFullModal && audioRef.current && isPlayingAudio) {
      audioRef.current.play().catch(() => {});
    }
  }, [showFullModal]);

  // High-performance passive scroll dimmer (Zero-TBT main-thread native scroll listener)
  useEffect(() => {
    const handleScrollDim = () => {
      const scrollY = window.scrollY;
      const viewportH = window.innerHeight;
      const progress = Math.min(scrollY / (viewportH * 1.4), 1);
      const opacity = Math.max(1 - progress * 0.75, 0.25);
      const blur = progress * 8;
      const scale = 1 + progress * 0.05;

      const posterEl = document.querySelector('.cinematic-poster-element');
      if (posterEl) {
        posterEl.style.opacity = opacity;
        posterEl.style.filter = blur > 0.5 ? `blur(${blur}px)` : 'none';
        posterEl.style.transform = `scale(${scale})`;
      }

      const videoEl = document.querySelector('.cinematic-video-element');
      if (videoEl) {
        videoEl.style.opacity = videoEl.classList.contains('is-loaded') ? opacity : '';
        videoEl.style.filter = blur > 0.5 ? `blur(${blur}px)` : 'none';
        videoEl.style.transform = `scale(${scale})`;
      }

      // Guaranteed instant playback restart when scrolling back to the top
      if (scrollY < 400 && videoRef.current && videoRef.current.paused) {
        videoRef.current.play().catch(() => {});
      }
    };

    window.addEventListener('scroll', handleScrollDim, { passive: true });
    return () => {
      window.removeEventListener('scroll', handleScrollDim);
      if (fadeRafRef.current) cancelAnimationFrame(fadeRafRef.current);
    };
  }, []);

  return (
    <div ref={container} className="cinematic-wrapper">
      {/* Background Ambient Audio (Lazy-loaded with preload="none" to eliminate 2.92MB upfront penalty) */}
      <audio ref={audioRef} loop src="/hero-audio-v2.mp3?v=20261120_v7" preload="none" />

      {/* Background Video Reel (Instant WebP LCP poster + smooth HLS overlay) */}
      <div className="cinematic-bg">
        {/* Layer 1: Pristine WebP poster rendered at 0.0s for instant sub-1.5s LCP (eliminates black screen) */}
        <img
          src="/hero-poster.webp"
          srcSet="/hero-poster-mobile.webp 960w, /hero-poster.webp 1920w"
          sizes="100vw"
          alt="Crayola Design Studio Architectural Walkthrough"
          className="cinematic-poster-element"
          width="1920"
          height="1080"
          fetchpriority="high"
          decoding="async"
        />

        {/* Layer 2: Adaptive HLS video fading smoothly over poster once decoded */}
        <video
          ref={videoRef}
          className={`cinematic-video-element ${videoLoaded ? 'is-loaded' : ''}`}
          autoPlay
          loop
          muted
          playsInline
          webkit-playsinline="true"
          onTimeUpdate={handleTimeUpdate}
          onPlaying={() => setVideoLoaded(true)}
        />
        <div className="cinematic-overlay" />
      </div>

      {/* Floating Control Hub */}
      <div className="cinematic-controls">
        <button
          onClick={toggleAudio}
          className={`control-pill ${isPlayingAudio ? 'active' : ''}`}
          title="Toggle ambient architectural sound"
          aria-label={isPlayingAudio ? 'Mute ambient sound' : 'Play ambient sound'}
        >
          <span className="eq-icon">
            <span className={`bar ${isPlayingAudio ? 'animating' : ''}`}></span>
            <span className={`bar ${isPlayingAudio ? 'animating' : ''}`}></span>
            <span className={`bar ${isPlayingAudio ? 'animating' : ''}`}></span>
          </span>
          <span className="pill-text">SOUND {isPlayingAudio ? 'ON' : 'OFF'}</span>
        </button>

        <button
          onClick={() => setShowFullModal(true)}
          className="control-pill tour-pill"
          title="Watch full 3D architectural walkthrough"
          aria-label="Watch full 3D architectural walkthrough"
        >
          <span className="play-icon">▶</span>
          <span className="pill-text pill-text-desktop">WATCH FULL 3D TOUR</span>
          <span className="pill-text pill-text-mobile">3D TOUR</span>
        </button>
      </div>

      {/* Full 3D Walkthrough Modal */}
      {showFullModal && (
        <div className="tour-modal-backdrop" onClick={() => setShowFullModal(false)}>
          <div className="tour-modal-container" onClick={(e) => e.stopPropagation()}>
            <div className="tour-modal-header">
              <div className="tour-modal-title">
                <span className="modal-label">CRAYOLA DESIGN STUDIO</span>
                <h3>Official 3D Architectural Walkthrough</h3>
              </div>
              <button
                className="btn-close-modal"
                onClick={() => setShowFullModal(false)}
                aria-label="Close modal"
              >
                ✕
              </button>
            </div>
            <div className="tour-modal-body">
              <video
                controls
                autoPlay
                playsInline
                webkit-playsinline="true"
                className="full-tour-video"
                src="/full-walkthrough.mp4?v=20261120_v7"
                poster="/hero-poster.webp"
              >
                Your browser does not support the video tag.
              </video>
            </div>
            <div className="tour-modal-footer">
              <p>Interior Design · Exterior Architecture · 3D Visualizations across Bangalore & Trichy</p>
            </div>
          </div>
        </div>
      )}

      {/* Scrollable Content Track */}
      <div className="cinematic-track">
        {children}
      </div>
    </div>
  );
}
