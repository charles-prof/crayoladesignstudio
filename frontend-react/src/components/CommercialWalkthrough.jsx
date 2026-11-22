import { useState } from 'react';
import { trackEvent } from '../utils/analytics';
import { useDwellTime, useTTFI } from '../hooks/useAnalytics';

/**
 * CommercialWalkthrough — Interactive Zone-Based Commercial Workspace Explorer
 * 
 * Allows corporate clients and visitors to explore commercial office interior zones:
 * Executive Boardroom, Open Workstations, Private Cabins, Reception Foyer, Acoustic Pods, and Conference Suites.
 * 
 * Instrumented with engagement analytics:
 * - Zone click-through (zones 01–06 tabs)
 * - View angle switches (e.g. View 01 vs View 02)
 * - Zone dwell time & Time-to-first-interaction (TTFI)
 */
export default function CommercialWalkthrough({ project }) {
  const zones = project.commercialZones || [];
  const [activeZoneIndex, setActiveZoneIndex] = useState(0);
  const [activeAngleIndex, setActiveAngleIndex] = useState(0);
  const activeZone = zones[activeZoneIndex] || zones[0];

  // Engagement tracking hooks
  const { recordInteraction } = useTTFI('Corporate Workspace Zones');
  useDwellTime(activeZone?.name, activeZone?.tag, 'Corporate Workspace Zones');

  const handleZoneChange = (idx) => {
    const targetZone = zones[idx];
    if (targetZone) {
      recordInteraction('zone_tab_click', targetZone.name);
      trackEvent('zone_click_through', {
        zone_index: idx + 1,
        zone_name: targetZone.name,
        category: targetZone.tag || 'Workplace Architecture',
        capacity: targetZone.capacity || 'Executive Capacity',
      });
    }
    setActiveZoneIndex(idx);
    setActiveAngleIndex(0);
  };

  const handleAngleChange = (aIdx) => {
    recordInteraction('angle_switch', `View 0${aIdx + 1}`);
    trackEvent('view_switch', {
      showcase: 'Corporate Workspace Zones',
      zone_name: activeZone?.name,
      view_number: aIdx + 1,
      total_views: activeZone?.gallery?.length || 1,
    });
    setActiveAngleIndex(aIdx);
  };

  const currentImage = (activeZone?.gallery && activeZone.gallery[activeAngleIndex]) || activeZone?.image;

  if (!zones.length) return null;

  return (
    <div className="commercial-walkthrough-container">
      {/* Walkthrough Header */}
      <div className="commercial-header">
        <div className="commercial-title-block">
          <span className="commercial-badge">INTERACTIVE OFFICE LAYOUT</span>
          <h3 className="commercial-title">Corporate Workspace Zones</h3>
          <p className="commercial-subtitle">
            Click any zone below to inspect the reception desk, manager cabins, VP suite, training room, boardroom, and cafeteria.
          </p>
        </div>
      </div>

      {/* Zone Selector Pills */}
      <div className="commercial-zone-pills">
        {zones.map((zone, idx) => {
          const isActive = idx === activeZoneIndex;
          return (
            <button
              key={zone.id || idx}
              type="button"
              className={`zone-pill-btn ${isActive ? 'active' : ''}`}
              onClick={() => handleZoneChange(idx)}
            >
              <span className="zone-pill-number">0{idx + 1}</span>
              <span className="zone-pill-label">{zone.name}</span>
            </button>
          );
        })}
      </div>

      {/* Main Interactive Stage */}
      <div className="commercial-stage">
        <div className="commercial-view-card">
          <div className="commercial-image-wrap">
            <img 
              src={currentImage} 
              alt={activeZone?.name}
              className="commercial-stage-img"
            />
            <div className="commercial-image-overlay">
              <span className="zone-indicator">ZONE 0{activeZoneIndex + 1} OF 0{zones.length}</span>
              <h4 className="zone-overlay-title">{activeZone?.name}</h4>
              
              {activeZone?.gallery && activeZone.gallery.length > 1 && (
                <div className="zone-angle-switcher">
                  {activeZone.gallery.map((img, aIdx) => (
                    <button
                      key={aIdx}
                      type="button"
                      className={`zone-angle-btn ${activeAngleIndex === aIdx ? 'active' : ''}`}
                      onClick={(e) => {
                        e.stopPropagation();
                        handleAngleChange(aIdx);
                      }}
                    >
                      View 0{aIdx + 1}
                    </button>
                  ))}
                </div>
              )}
            </div>
          </div>

          <div className="commercial-details-drawer">
            <div className="drawer-meta-header">
              <span className="drawer-zone-tag">{activeZone?.tag || 'Workplace Architecture'}</span>
              <span className="drawer-zone-capacity">{activeZone?.capacity || 'Executive Capacity'}</span>
            </div>
            <h4 className="drawer-zone-title">{activeZone?.title || activeZone?.name}</h4>
            <p className="drawer-zone-desc">{activeZone?.desc}</p>
            
            {activeZone?.features && (
              <div className="drawer-features-list">
                {activeZone.features.map((feat, fIdx) => (
                  <div key={fIdx} className="drawer-feature-item">
                    <span className="feature-dot">✦</span>
                    <span className="feature-text">{feat}</span>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
