import { useEffect, useRef, useCallback } from 'react';
import { trackEvent } from '../utils/analytics';

/**
 * useDwellTime — Tracks seconds spent viewing a specific active zone or pin.
 * 
 * Automatically handles:
 * - Zone transitions (fires 'zone_dwell_time' when switching zones)
 * - Component unmounting (fires when leaving the page)
 * - Browser tab visibility (pauses accumulation when user minimizes or switches tabs)
 * - Filters out micro-interactions (< 1 second) to prevent skewing reports
 * 
 * @param {string} activeZoneName - Name or title of the active zone (e.g. "Club House", "Executive Boardroom")
 * @param {string} category - Category or tag of the zone (e.g. "Amenities", "Formal Meetings")
 * @param {string} showcaseName - Parent showcase (e.g. "Rudra Masterplan", "Corporate Workspace")
 */
export const useDwellTime = (activeZoneName, category = 'General', showcaseName = 'Interactive Showcase') => {
  const stateRef = useRef({
    activeZoneName,
    category,
    showcaseName,
    activeStartTime: Date.now(),
    accumulatedSeconds: 0,
    isVisible: !document.hidden,
  });

  // Keep latest names in ref without triggering effects
  useEffect(() => {
    stateRef.current.showcaseName = showcaseName;
  }, [showcaseName]);

  const flushDwellTime = useCallback(() => {
    const current = stateRef.current;
    if (!current.activeZoneName) return;

    let finalSeconds = current.accumulatedSeconds;
    if (current.isVisible && current.activeStartTime) {
      finalSeconds += Math.round((Date.now() - current.activeStartTime) / 1000);
    }

    // Only log meaningful engagements (>= 1s)
    if (finalSeconds >= 1) {
      trackEvent('zone_dwell_time', {
        showcase: current.showcaseName,
        zone_name: current.activeZoneName,
        category: current.category,
        duration_seconds: finalSeconds,
      });
    }

    // Reset counters
    current.accumulatedSeconds = 0;
    current.activeStartTime = Date.now();
  }, []);

  // Handle visibility changes (pause when user leaves tab)
  useEffect(() => {
    const handleVisibilityChange = () => {
      const current = stateRef.current;
      if (document.hidden) {
        if (current.isVisible && current.activeStartTime) {
          current.accumulatedSeconds += Math.round((Date.now() - current.activeStartTime) / 1000);
        }
        current.isVisible = false;
        current.activeStartTime = null;
      } else {
        current.isVisible = true;
        current.activeStartTime = Date.now();
      }
    };

    document.addEventListener('visibilitychange', handleVisibilityChange);
    return () => {
      document.removeEventListener('visibilitychange', handleVisibilityChange);
    };
  }, []);

  // Re-run timer whenever active zone or category changes
  useEffect(() => {
    // Flush previous zone before starting new one
    flushDwellTime();

    stateRef.current.activeZoneName = activeZoneName;
    stateRef.current.category = category;
    stateRef.current.accumulatedSeconds = 0;
    stateRef.current.activeStartTime = document.hidden ? null : Date.now();
    stateRef.current.isVisible = !document.hidden;

    return () => {
      flushDwellTime();
    };
  }, [activeZoneName, category, flushDwellTime]);
};

/**
 * useTTFI — Tracks Time-To-First-Interaction.
 * 
 * Measures how quickly a buyer or client initiates their first click or tap
 * after the interactive component is mounted in view. Validates that the UI
 * is self-explanatory and intuitive.
 * 
 * @param {string} showcaseName - Name of the interactive showcase
 * @returns {Function} recordInteraction - Optional manual trigger if not relying on container clicks
 */
export const useTTFI = (showcaseName = 'Interactive Showcase') => {
  const mountTimeRef = useRef(Date.now());
  const hasInteractedRef = useRef(false);

  const recordInteraction = useCallback((interactionType = 'click', targetName = '') => {
    if (hasInteractedRef.current) return;
    hasInteractedRef.current = true;

    const elapsedSeconds = Math.max(1, Math.round((Date.now() - mountTimeRef.current) / 1000));
    trackEvent('time_to_first_interaction', {
      showcase: showcaseName,
      duration_seconds: elapsedSeconds,
      interaction_type: interactionType,
      target: targetName || 'ui_element',
    });
  }, [showcaseName]);

  return { recordInteraction };
};
