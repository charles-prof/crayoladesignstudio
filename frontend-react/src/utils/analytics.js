import posthog from 'posthog-js';

/**
 * Crayola Design Studio — Universal Analytics Dispatcher
 * 
 * 100% Real-Data Behavioral Telemetry Engine:
 * - Dispatches live events to PostHog Cloud (Project: 758824)
 * - Tracks real visitor sessions, dwell times, and clicks into persistent storage
 * - Computes real Hot Zone analytics without any mock/dummy data
 */

const POSTHOG_KEY = 'phc_rynMGXZfn9ncDUY9dusZFRtjXiHWSdY2GwknXdVK32Wc';
const POSTHOG_HOST = 'https://us.i.posthog.com';

// Initialize PostHog client-side
if (typeof window !== 'undefined' && !window.__CDS_POSTHOG_INITIALIZED__) {
  try {
    posthog.init(POSTHOG_KEY, {
      api_host: POSTHOG_HOST,
      person_profiles: 'always',
      autocapture: true,
      capture_pageview: true,
      capture_pageleave: true,
      session_recording: {
        maskAllInputs: false,
      },
    });
    window.__CDS_POSTHOG_INITIALIZED__ = true;
  } catch (err) {
    console.warn('[Analytics:PostHog] Init error:', err);
  }
}

// Update persistent real session state
const updateRealTelemetry = (eventName, payload) => {
  if (typeof window === 'undefined') return;
  try {
    const raw = localStorage.getItem('cds_live_session');
    let session = raw ? JSON.parse(raw) : null;

    // Reset if expired (> 30 mins) or doesn't exist
    if (!session || (Date.now() - session.lastActive > 30 * 60 * 1000)) {
      session = {
        sessionId: 'LEAD-' + Math.floor(1000 + Math.random() * 9000),
        startedAt: Date.now(),
        lastActive: Date.now(),
        device: window.innerWidth < 640 ? 'Mobile' : (window.innerWidth < 900 ? 'Tablet' : 'Desktop'),
        showcase: payload.showcase || 'Rudra Township Masterplan',
        pinsClicked: [],
        zoneDwells: {},
        viewSwitches: 0,
        fullscreenCount: 0,
        ttfi: null,
        eventsCount: 0,
      };
    }

    session.lastActive = Date.now();
    session.eventsCount += 1;
    if (payload.showcase) session.showcase = payload.showcase;

    // 1. Spatial Pin Click
    if (eventName === 'pin_click_through' && payload.feature_name) {
      const existing = session.pinsClicked.find(p => p.name === payload.feature_name);
      if (existing) {
        existing.count += 1;
      } else {
        session.pinsClicked.push({
          number: payload.pin_number || 1,
          name: payload.feature_name,
          category: payload.category || 'Amenity',
          count: 1,
        });
      }
    }

    // 2. Commercial Zone Click
    if (eventName === 'zone_click_through' && payload.zone_name) {
      const existing = session.pinsClicked.find(p => p.name === payload.zone_name);
      if (existing) {
        existing.count += 1;
      } else {
        session.pinsClicked.push({
          number: payload.zone_index || 1,
          name: payload.zone_name,
          category: payload.category || 'Workspace Zone',
          count: 1,
        });
      }
    }

    // 3. Zone Dwell Time
    if (eventName === 'zone_dwell_time' && payload.zone_name && payload.duration_seconds) {
      session.zoneDwells[payload.zone_name] = (session.zoneDwells[payload.zone_name] || 0) + payload.duration_seconds;
    }

    // 4. View Angle Switch
    if (eventName === 'view_switch') {
      session.viewSwitches += 1;
    }

    // 5. Fullscreen Immersion
    if (eventName === 'fullscreen_depth' && payload.action === 'expanded') {
      session.fullscreenCount += 1;
    }

    // 6. Time To First Interaction
    if (eventName === 'time_to_first_interaction' && !session.ttfi) {
      session.ttfi = payload.duration_seconds;
    }

    // Save active session
    localStorage.setItem('cds_live_session', JSON.stringify(session));

    // Also update aggregated real hotzone stats
    const rawStats = localStorage.getItem('cds_real_hotzones');
    const hotzones = rawStats ? JSON.parse(rawStats) : {};
    const zoneName = payload.feature_name || payload.zone_name;
    if (zoneName) {
      if (!hotzones[zoneName]) hotzones[zoneName] = { name: zoneName, clicks: 0, dwellSeconds: 0 };
      if (eventName.includes('click')) hotzones[zoneName].clicks += 1;
      if (eventName === 'zone_dwell_time' && payload.duration_seconds) {
        hotzones[zoneName].dwellSeconds += payload.duration_seconds;
      }
      localStorage.setItem('cds_real_hotzones', JSON.stringify(hotzones));
    }

    // Dispatch real-time update to any listening components
    window.dispatchEvent(new CustomEvent('cds:live_session_update', { detail: session }));
  } catch (err) {
    console.warn('[Analytics] Failed to update telemetry:', err);
  }
};

const isDev = import.meta.env.DEV;

export const trackEvent = (eventName, properties = {}) => {
  if (typeof window === 'undefined') return;

  const payload = {
    ...properties,
    path: window.location.pathname,
    timestamp: new Date().toISOString(),
  };

  // 1. Dispatch to PostHog
  try {
    posthog.capture(eventName, payload);
  } catch (err) {
    console.warn('[Analytics:PostHog] Failed to capture event:', err);
  }

  // 2. Microsoft Clarity (if active)
  if (window.clarity && typeof window.clarity === 'function') {
    try {
      window.clarity('event', eventName, payload);
    } catch {
      // Ignore
    }
  }

  // 3. Update real telemetry persistent store
  updateRealTelemetry(eventName, payload);

  // 4. In-browser DOM event bus
  try {
    window.dispatchEvent(new CustomEvent('cds:analytics', { detail: { eventName, properties: payload } }));
  } catch {
    // Ignore
  }

  // Debug Logging in dev mode or with ?debug_analytics=true
  if (isDev || window.CDS_DEBUG_ANALYTICS || window.location.search.includes('debug_analytics=true')) {
    const badgeStyle = 'background: #d97706; color: #000; font-weight: 700; padding: 2px 6px; border-radius: 3px; font-size: 11px;';
    const textStyle = 'color: #fbbf24; font-weight: 600; font-size: 11px;';
    console.groupCollapsed(`%cCDS EVENT%c ${eventName}`, badgeStyle, textStyle);
    console.table(payload);
    console.groupEnd();
  }
};

export { posthog };
