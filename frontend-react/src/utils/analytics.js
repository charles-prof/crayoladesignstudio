/**
 * Crayola Design Studio — Universal Analytics Dispatcher
 * 
 * Routes custom interaction events (pin clicks, zone switches, dwell time, TTFI)
 * to any configured free / open-source analytics engine:
 * 
 * 1. PostHog (Open-source, free tier: 1M events/mo + session replays) -> window.posthog.capture()
 * 2. Microsoft Clarity (Free forever, unlimited heatmaps & replays)   -> window.clarity('event', ...)
 * 3. Umami (100% Open-source, privacy-first)                          -> window.umami.track()
 * 4. Google Analytics 4 (GA4)                                         -> window.gtag('event', ...)
 * 
 * Works out-of-the-box in development and production with zero external bundle dependencies.
 */

// Global debug flag (can also be toggled in console via `window.CDS_DEBUG_ANALYTICS = true`)
const isDev = import.meta.env.DEV;

export const trackEvent = (eventName, properties = {}) => {
  if (typeof window === 'undefined') return;

  const payload = {
    ...properties,
    path: window.location.pathname,
    timestamp: new Date().toISOString(),
  };

  let dispatched = false;

  // 1. PostHog (Open Source)
  if (window.posthog && typeof window.posthog.capture === 'function') {
    try {
      window.posthog.capture(eventName, payload);
      dispatched = true;
    } catch (err) {
      console.warn('[Analytics:PostHog] Failed to capture event:', err);
    }
  }

  // 2. Microsoft Clarity (Heatmaps & Session Recordings)
  if (window.clarity && typeof window.clarity === 'function') {
    try {
      window.clarity('event', eventName, payload);
      dispatched = true;
    } catch (err) {
      console.warn('[Analytics:Clarity] Failed to capture event:', err);
    }
  }

  // 3. Umami (Open Source Privacy Analytics)
  if (window.umami && typeof window.umami.track === 'function') {
    try {
      window.umami.track(eventName, payload);
      dispatched = true;
    } catch (err) {
      console.warn('[Analytics:Umami] Failed to capture event:', err);
    }
  }

  // 4. Google Analytics 4 (gtag.js)
  if (window.gtag && typeof window.gtag === 'function') {
    try {
      window.gtag('event', eventName, payload);
      dispatched = true;
    } catch (err) {
      console.warn('[Analytics:GA4] Failed to capture event:', err);
    }
  }

  // 5. In-browser DOM event bus (enables custom integrations or dashboard monitors)
  try {
    window.dispatchEvent(new CustomEvent('cds:analytics', { detail: { eventName, properties: payload } }));
  } catch {
    // Ignore in older environments
  }

  // Development & Debug Console Logging
  if (isDev || window.CDS_DEBUG_ANALYTICS || window.location.search.includes('debug_analytics=true')) {
    const badgeStyle = 'background: #d97706; color: #000; font-weight: 700; padding: 2px 6px; border-radius: 3px; font-size: 11px;';
    const textStyle = 'color: #fbbf24; font-weight: 600; font-size: 11px;';
    console.groupCollapsed(`%cCDS EVENT%c ${eventName}`, badgeStyle, textStyle);
    console.table(payload);
    console.log('Dispatched to active providers:', {
      PostHog: Boolean(window.posthog),
      Clarity: Boolean(window.clarity),
      Umami: Boolean(window.umami),
      GA4: Boolean(window.gtag),
    });
    console.groupEnd();
  }
};
