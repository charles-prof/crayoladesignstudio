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

  // Universal Adaptive HLS Stream Loader
  useEffect(() => {
    const video = videoRef.current;
    if (!video) return;

    let hlsInstance = null;
    const hlsSource = '/hero-stream/master.m3u8';

    if (video.canPlayType('application/vnd.apple.mpegurl')) {
      // Native Apple HLS hardware pipeline (Safari on iOS & macOS)
      video.src = hlsSource;
      video.play().catch(() => {});
    } else {
      // Lightweight on-demand hls.js for Chrome, Firefox, Edge, Android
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
              // Fallback to MP4 on fatal decoding error
              video.src = '/hero-reel.mp4?v=20261120_v7';
              video.play().catch(() => {});
            }
          });
        } else {
          // Fallback for legacy browsers without Media Source Extensions
          video.src = '/hero-reel.mp4?v=20261120_v7';
        }
      }).catch(() => {
        video.src = '/hero-reel.mp4?v=20261120_v7';
      });
    }

    return () => {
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
    // Cinematic scroll dimmer
    gsap.to('.cinematic-video-element', {
      scrollTrigger: {
        trigger: '.cinematic-track',
        start: 'top top',
        end: 'bottom bottom',
        scrub: true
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

      {/* Background Video Reel (Adaptive HLS Stream with instant WebP LCP poster) */}
      <div className="cinematic-bg">
        <video
          ref={videoRef}
          className="cinematic-video-element"
          autoPlay
          loop
          muted
          playsInline
          webkit-playsinline="true"
          poster="/hero-poster.webp"
          onTimeUpdate={handleTimeUpdate}
          onPlaying={() => setVideoLoaded(true)}
          style={{
            opacity: videoLoaded ? 1 : 0,
            transition: 'opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1)',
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
