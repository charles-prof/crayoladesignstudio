import { useState, useRef, useEffect } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useGSAP } from '@gsap/react';

gsap.registerPlugin(ScrollTrigger);

export default function CinematicExperience({ children }) {
  const container = useRef();
  const videoRef = useRef();
  const audioRef = useRef();
  const [isPlayingAudio, setIsPlayingAudio] = useState(false);
  const [showFullModal, setShowFullModal] = useState(false);
  const [videoLoaded, setVideoLoaded] = useState(false);

  // Universal Adaptive HLS Stream Loader & Guaranteed Loop Engine
  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    let hlsInstance = null;
    const hlsSource = '/hero-stream/master.m3u8';

    // Loop handler for HLS VOD playlist end
    const handleEnded = () => {
      video.currentTime = 0;
      video.play().catch(() => {});
    };
    video.addEventListener('ended', handleEnded);

    // Scroll-to-top playback resurrection: always ensure video is playing when at hero
    const handleScroll = () => {
      if (window.scrollY < 400 && video.paused) {
        video.play().catch(() => {});
      }
    };

    // Tab visibility recovery
    const handleVisibility = () => {
      if (document.visibilityState === 'visible' && window.scrollY < 600) {
        video.play().catch(() => {});
      }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    document.addEventListener('visibilitychange', handleVisibility);

    const startHlsEngine = () => {
      if (!video) return;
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
              maxBufferLength: 6,         // Strict memory guard: buffer at most 2 segments (6s)
              maxMaxBufferLength: 9,
              enableWorker: true,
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

    // Yield HLS loading to browser idle time so initial React mount incurs 0ms TBT
    let hlsTimer = null;
    let hlsIdle = null;
    if ('requestIdleCallback' in window) {
      hlsIdle = window.requestIdleCallback(startHlsEngine, { timeout: 400 });
    } else {
      hlsTimer = setTimeout(startHlsEngine, 100);
    }

    return () => {
      if (hlsIdle && 'cancelIdleCallback' in window) window.cancelIdleCallback(hlsIdle);
      if (hlsTimer) clearTimeout(hlsTimer);
      video.removeEventListener('ended', handleEnded);
      window.removeEventListener('scroll', handleScroll);
      document.removeEventListener('visibilitychange', handleVisibility);
      if (hlsInstance) {
        hlsInstance.destroy();
      }
    };
  }, []);

  // Toggle ambient audio
  const toggleAudio = () => {
    if (!audioRef.current) return;
    if (isPlayingAudio) {
      gsap.to(audioRef.current, {
        volume: 0,
        duration: 0.8,
        onComplete: () => {
          audioRef.current.pause();
          setIsPlayingAudio(false);
        }
      });
    } else {
      // Sync audio position to video playback position
      if (videoRef.current && audioRef.current) {
        try {
          audioRef.current.currentTime = videoRef.current.currentTime;
        } catch (_) {}
      }
      audioRef.current.volume = 0;
      audioRef.current.play().then(() => {
        setIsPlayingAudio(true);
        gsap.to(audioRef.current, { volume: 0.75, duration: 1.2 });
      }).catch(err => {
        console.warn('Audio play error:', err);
      });
    }
  };

  // Re-sync ambient audio if video loops or seeks
  const handleTimeUpdate = () => {
    if (isPlayingAudio && audioRef.current && videoRef.current) {
      const diff = Math.abs(audioRef.current.currentTime - videoRef.current.currentTime);
      if (diff > 0.5) {
        try {
          audioRef.current.currentTime = videoRef.current.currentTime;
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

  useGSAP(() => {
    // Cinematic scroll dimmer: dims video and poster as user explores content
    gsap.to('.cinematic-video-element, .cinematic-poster-element', {
      scrollTrigger: {
        trigger: '.cinematic-track',
        start: 'top top',
        end: 'bottom bottom',
        scrub: true,
        onLeaveBack: () => {
          // Guaranteed instant playback restart when scrolling back to the top
          if (videoRef.current && videoRef.current.paused) {
            videoRef.current.play().catch(() => {});
          }
        }
      },
      opacity: 0.25,
      filter: 'blur(8px)',
      scale: 1.05
    });
  }, { scope: container });

  return (
    <div ref={container} className="cinematic-wrapper">
      {/* Background Ambient Audio (Lazy-loaded with preload="none" to eliminate 2.92MB upfront penalty) */}
      <audio ref={audioRef} loop src="/hero-audio-v2.mp3?v=20261120_v7" preload="none" />

      {/* Background Video Reel (Instant WebP LCP poster + smooth HLS overlay) */}
      <div className="cinematic-bg">
        {/* Layer 1: Pristine WebP poster rendered at 0.0s for instant sub-1.5s LCP (eliminates black screen) */}
        <img
          src="/hero-poster.webp"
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
          className="cinematic-video-element"
          autoPlay
          loop
          muted
          playsInline
          webkit-playsinline="true"
          onTimeUpdate={handleTimeUpdate}
          onPlaying={() => {
            setVideoLoaded(true);
            gsap.to(videoRef.current, { opacity: 0.96, duration: 0.5, ease: 'power2.out' });
          }}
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
