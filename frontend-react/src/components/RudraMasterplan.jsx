import { useState, useRef } from 'react';
import { trackEvent } from '../utils/analytics';
import { useDwellTime, useTTFI } from '../hooks/useAnalytics';

/**
 * RudraMasterplan — Interactive 3D Township Masterplan Explorer
 * 
 * Allows visitors to explore the 24-acre Rudra township masterplan.
 * Clicking spatial pins reveals curated photorealistic renders in a 
 * non-intrusive side drawer (keeping the master layout in context).
 * 
 * Instrumented with engagement analytics:
 * - Pin / Zone click-through (pins 01–09 & bottom pills)
 * - Clean aerial toggle vs interactive pins
 * - View-switch depth (multi-angle streetscapes 01–05)
 * - Fullscreen visual immersion
 * - Zone dwell time & Time-to-first-interaction (TTFI)
 */
export default function RudraMasterplan({ project }) {
  const [selectedPin, setSelectedPin] = useState(project.masterplanPins?.[0] || null);
  const [showPins, setShowPins] = useState(true);
  const [activeImageIndex, setActiveImageIndex] = useState(0);
  const [isLightboxOpen, setIsLightboxOpen] = useState(false);
  const mapContainerRef = useRef(null);

  const pins = project.masterplanPins || [];
  const currentMap = project.masterLayout3D || project.thumbnail;

  // Engagement tracking hooks
  const { recordInteraction } = useTTFI('Rudra Township Masterplan');
  useDwellTime(selectedPin?.name, selectedPin?.category, 'Rudra Township Masterplan');

  // Helper to switch selected pin and reset any multi-image index
  const handleSelectPin = (pin, source = 'canvas_pin') => {
    recordInteraction('pin_click', pin.name);
    trackEvent('pin_click_through', {
      pin_number: pins.findIndex((p) => p.id === pin.id) + 1,
      pin_id: pin.id,
      feature_name: pin.name,
      category: pin.category,
      source,
    });
    setSelectedPin(pin);
    setActiveImageIndex(0);
  };

  // View mode toggle handler
  const handleToggleViewMode = (enablePins) => {
    recordInteraction('view_mode_toggle', enablePins ? 'interactive_pins' : 'clean_aerial');
    trackEvent('clean_aerial_toggle', {
      mode: enablePins ? 'interactive_pins' : 'clean_aerial',
    });
    setShowPins(enablePins);
  };

  // Cycle to previous / next pin
  const handleNavigatePin = (direction) => {
    if (!selectedPin) return;
    const currentIndex = pins.findIndex((p) => p.id === selectedPin.id);
    const nextIndex = direction === 'next'
      ? (currentIndex + 1) % pins.length
      : (currentIndex - 1 + pins.length) % pins.length;
    const nextPin = pins[nextIndex];

    recordInteraction('sequential_nav', direction);
    trackEvent('zone_sequential_nav', {
      direction,
      from_pin: selectedPin.name,
      to_pin: nextPin.name,
    });
    handleSelectPin(nextPin, 'drawer_nav');
  };

  // Switch multi-angle street view
  const handleSwitchView = (gIdx) => {
    recordInteraction('view_switch', `View 0${gIdx + 1}`);
    trackEvent('view_switch', {
      showcase: 'Rudra Township Masterplan',
      zone_name: selectedPin?.name,
      view_number: gIdx + 1,
      total_views: selectedPin?.gallery?.length || 1,
    });
    setActiveImageIndex(gIdx);
  };

  // Fullscreen lightbox triggers
  const handleOpenLightbox = () => {
    recordInteraction('fullscreen_expand', selectedPin?.name);
    trackEvent('fullscreen_depth', {
      showcase: 'Rudra Township Masterplan',
      zone_name: selectedPin?.name,
      action: 'expanded',
    });
    setIsLightboxOpen(true);
  };

  const handleCloseLightbox = () => {
    trackEvent('fullscreen_depth', {
      showcase: 'Rudra Township Masterplan',
      zone_name: selectedPin?.name,
      action: 'closed',
    });
    setIsLightboxOpen(false);
  };

  // Get current active render for the selected pin
  const activeImage = selectedPin?.gallery 
    ? selectedPin.gallery[activeImageIndex] 
    : (selectedPin?.image || project.thumbnail);

  return (
    <div className="rudra-masterplan-container">
      {/* Viewport Control Bar */}
      <div className="masterplan-header">
        <div className="masterplan-title-block">
          <span className="masterplan-badge">TOWNSHIP MASTERPLAN & 3D RENDERS</span>
          <h3 className="masterplan-title">24-Acre Township Exploration</h3>
          <p className="masterplan-subtitle">
            Select any zone on the map or click the pins below to view 3D designs for the entrance arch, clubhouse, swimming pool, central park, and residential avenues.
          </p>
        </div>

        {/* View Mode Toggle (Interactive Pins vs Clean Aerial View) */}
        <div className="masterplan-view-toggles">
          <button
            type="button"
            className={`view-toggle-btn ${showPins ? 'active' : ''}`}
            onClick={() => handleToggleViewMode(true)}
          >
            ● Interactive Pins
          </button>
          <button
            type="button"
            className={`view-toggle-btn ${!showPins ? 'active' : ''}`}
            onClick={() => handleToggleViewMode(false)}
          >
            Clean Aerial View
          </button>
        </div>
      </div>

      {/* Main Interactive Map & Side Drawer Split */}
      <div className="masterplan-canvas-wrapper" ref={mapContainerRef}>
        {/* Map Canvas with Interactive Pins */}
        <div className="masterplan-canvas">
          <img
            src={currentMap}
            alt="Rudra 3D Master Layout Aerial"
            className="masterplan-base-img"
          />

          {/* Interactive Spatial Pins (Rendered when showPins is true) */}
          {showPins && pins.map((pin, idx) => {
            const isSelected = selectedPin?.id === pin.id;
            return (
              <button
                key={pin.id}
                type="button"
                className={`spatial-pin ${isSelected ? 'active' : ''}`}
                style={{
                  left: `${pin.x}%`,
                  top: `${pin.y}%`,
                }}
                onClick={() => handleSelectPin(pin, 'canvas_pin')}
                aria-label={`Zone ${idx + 1}: ${pin.name}`}
              >
                <span className="pin-pulse-ring" />
                <span className="pin-core">
                  <span className="pin-num">{idx + 1}</span>
                </span>

                {/* Hover Tooltip */}
                <span className="pin-tooltip">
                  <span className="pin-tooltip-cat">{pin.category}</span>
                  <span className="pin-tooltip-name">{pin.name}</span>
                </span>
              </button>
            );
          })}
        </div>

        {/* Context-Aware Side Drawer / Split Card */}
        {selectedPin && (
          <aside className="masterplan-drawer">
            {/* Drawer Header */}
            <div className="drawer-header">
              <div className="drawer-meta">
                <span className="drawer-zone-tag">{selectedPin.category}</span>
                <h4 className="drawer-zone-title">{selectedPin.name}</h4>
              </div>
              <button
                type="button"
                className="drawer-close-btn"
                onClick={() => setSelectedPin(null)}
                aria-label="Close Zone Details"
              >
                ✕
              </button>
            </div>

            {/* Selected Zone Primary Render */}
            <div className="drawer-visual-frame" onClick={handleOpenLightbox}>
              <img
                src={activeImage}
                alt={selectedPin.name}
                className="drawer-main-img"
              />
              <button type="button" className="drawer-expand-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.5">
                  <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                </svg>
                <span>Expand Fullscreen</span>
              </button>
            </div>

            {/* Multi-angle Mini Carousel (e.g. for multiple street views) */}
            {selectedPin.gallery && selectedPin.gallery.length > 1 && (
              <div className="drawer-mini-gallery">
                {selectedPin.gallery.map((imgUrl, gIdx) => (
                  <button
                    key={gIdx}
                    type="button"
                    className={`mini-thumb-btn ${activeImageIndex === gIdx ? 'active' : ''}`}
                    onClick={() => handleSwitchView(gIdx)}
                  >
                    <img src={imgUrl} alt={`Street View ${gIdx + 1}`} />
                    <span className="mini-thumb-label">View 0{gIdx + 1}</span>
                  </button>
                ))}
              </div>
            )}

            {/* Zone Description */}
            <p className="drawer-description">{selectedPin.desc}</p>

            {/* Zone Sequential Navigation Footer */}
            <div className="drawer-nav-footer">
              <button
                type="button"
                className="drawer-nav-btn"
                onClick={() => handleNavigatePin('prev')}
              >
                ← Prev Zone
              </button>
              <span className="drawer-zone-counter">
                {pins.findIndex((p) => p.id === selectedPin.id) + 1} / {pins.length}
              </span>
              <button
                type="button"
                className="drawer-nav-btn"
                onClick={() => handleNavigatePin('next')}
              >
                Next Zone →
              </button>
            </div>
          </aside>
        )}
      </div>

      {/* Quick Zone Navigation Pills */}
      <div className="masterplan-zone-pills-bar">
        <span className="zone-bar-label">Explore Zones:</span>
        <div className="zone-pills-scroll">
          {pins.map((pin, idx) => {
            const isSelected = selectedPin?.id === pin.id;
            return (
              <button
                key={pin.id}
                type="button"
                className={`zone-pill ${isSelected ? 'active' : ''}`}
                onClick={() => handleSelectPin(pin, 'bottom_pill')}
              >
                <span className="zone-pill-num">0{idx + 1}</span>
                <span className="zone-pill-name">{pin.name}</span>
              </button>
            );
          })}
        </div>
      </div>

      {/* Fullscreen Lightbox Modal */}
      {isLightboxOpen && (
        <div className="masterplan-lightbox" onClick={handleCloseLightbox}>
          <div className="lightbox-content" onClick={(e) => e.stopPropagation()}>
            <img src={activeImage} alt={selectedPin?.name} className="lightbox-img" />
            <div className="lightbox-caption">
              <div>
                <span className="lightbox-cat">{selectedPin?.category}</span>
                <h3 className="lightbox-title">{selectedPin?.name}</h3>
              </div>
              <button
                type="button"
                className="lightbox-close"
                onClick={handleCloseLightbox}
              >
                ✕ Close
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
