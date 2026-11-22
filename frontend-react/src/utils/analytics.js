import posthog from 'posthog-js';

/**
 * Crayola Design Studio — Universal Analytics Dispatcher
 * 
 * Routes custom interaction events (pin clicks, zone switches, dwell time, TTFI)
 * directly into PostHog with session replay, heatmaps, and buyer funnel tracking,
 * and maintains a real-time local event stream for the Sales Intelligence Dashboard.
 * 
 * Project: Crayola Design Studio (ID: 758824)
 * Region: US Cloud (https://us.i.posthog.com)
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

  // 3. Local buffer for Live Sales Intelligence Dashboard
  try {
    const raw = localStorage.getItem('cds_recent_events');
    const list = raw ? JSON.parse(raw) : [];
    list.unshift({ eventName, properties: payload, time: Date.now() });
    if (list.length > 50) list.pop();
    localStorage.setItem('cds_recent_events', JSON.stringify(list));
  } catch {
    // Ignore storage errors
  }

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
