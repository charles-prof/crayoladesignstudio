import { useState, useEffect, useCallback } from 'react';
import { NavLink } from 'react-router-dom';

/**
 * SalesIntelligence — Multi-Visitor Buyer Intent & Hot Zone Dashboard
 *
 * Fetches anonymized, aggregated visitor telemetry across 24h / 7d / 30d
 * from `/api/sales-intel.php` (server-side PostHog Query proxy).
 * Strictly excludes Session Replay links, raw session IDs, and PII.
 */

function formatRelativeTime(isoString) {
  if (!isoString) return 'Recently';
  const diffSec = Math.max(0, Math.floor((Date.now() - new Date(isoString).getTime()) / 1000));
  if (diffSec < 60) return 'Just now';
  if (diffSec < 3600) return `${Math.floor(diffSec / 60)}m ago`;
  if (diffSec < 86400) return `${Math.floor(diffSec / 3600)}h ago`;
  const days = Math.floor(diffSec / 86400);
  return `${days} day${days > 1 ? 's' : ''} ago`;
}

function formatDuration(seconds) {
  if (!seconds || seconds <= 0) return '0s';
  if (seconds < 60) return `${seconds}s`;
  const mins = Math.floor(seconds / 60);
  const rem = seconds % 60;
  return rem > 0 ? `${mins}m ${rem}s` : `${mins}m`;
}

function buildLeadCopy(lead) {
  const topZone = lead.zones?.[0]?.name;
  const durationLabel = lead.dwellSeconds > 0 ? formatDuration(lead.dwellSeconds) : `${lead.pageviews || 1} pageviews`;
  const focusSubject = topZone || lead.showcase || 'our architectural portfolio';

  const pitch = topZone
    ? `Buyer Telemetry (${lead.location}): Inspected ${focusSubject} for ${durationLabel}${lead.viewSwitches > 0 ? ` across ${lead.viewSwitches} angle switches` : ''}${lead.fullscreenCount > 0 ? ' with fullscreen immersion' : ''}. Recommendation: Open the conversation referencing ${focusSubject} finishes, spatial layout, and brochure specifications.`
    : `Buyer Telemetry (${lead.location}): Explored ${lead.showcase} (${lead.paths?.join(', ') || 'portfolio'}) across ${lead.pageviews || 1} pageview${(lead.pageviews || 1) > 1 ? 's' : ''}. Recommendation: Share the tailored architectural walkthrough and offer a 1-on-1 design consultation for ${lead.showcase}.`;

  const whatsapp = `Hello! Thank you for exploring ${lead.showcase} on Crayola Design Studio. Would you like our team to share detailed layout drawings and project specifications${topZone ? ` for ${topZone}` : ''}?`;

  const crm = `${lead.id} (${lead.location}, ${lead.device}) — Showcase: ${lead.showcase}. Focus: ${focusSubject}. Intent Score: ${lead.score}/100.`;

  return { pitch, whatsapp, crm };
}

export default function SalesIntelligence() {
  const [days, setDays] = useState(7);
  const [activeShowcase, setActiveShowcase] = useState('all'); // 'all' | 'rudra' | 'workspace'
  const [copiedId, setCopiedId] = useState(null);
  const [intelData, setIntelData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [errorMsg, setErrorMsg] = useState('');

  const fetchIntel = useCallback(async (selectedDays, forceRefresh = false) => {
    setLoading(true);
    setErrorMsg('');
    try {
      const url = `/api/sales-intel.php?days=${selectedDays}${forceRefresh ? '&refresh=1' : ''}`;
      const res = await fetch(url, { headers: { Accept: 'application/json' } });
      if (!res.ok) {
        throw new Error(`HTTP ${res.status}`);
      }
      const data = await res.json();
      if (data.error) {
        throw new Error(data.error);
      }
      setIntelData(data);
    } catch (err) {
      setErrorMsg(
        err.message === 'HTTP 404'
          ? 'Live server proxy unavailable in local dev preview.'
          : 'Unable to load multi-visitor telemetry right now.'
      );
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    fetchIntel(days);
  }, [days, fetchIntel]);

  const handleCopy = (text, id) => {
    navigator.clipboard.writeText(text);
    setCopiedId(id);
    setTimeout(() => setCopiedId(null), 2500);
  };

  const leads = intelData?.leads || [];
  const rawHotzones = intelData?.hotzones || [];
  const summary = intelData?.summary || {};

  const filteredHotzones = rawHotzones.filter((z) => {
    if (activeShowcase === 'all') return true;
    const sc = (z.showcase || '').toLowerCase();
    return activeShowcase === 'rudra' ? sc.includes('rudra') : !sc.includes('rudra');
  });

  const totalHotzoneClicks = filteredHotzones.reduce((acc, z) => acc + (z.clicks || 0), 0) || 1;
  const sortedHotzones = filteredHotzones.map((z, idx) => ({
    rank: `0${idx + 1}`,
    name: z.name,
    clicks: z.clicks || 0,
    dwell: z.dwellSeconds > 0 ? `${formatDuration(z.dwellSeconds)} dwell` : 'Inspected',
    pct: Math.min(100, Math.round(((z.clicks || 1) / totalHotzoneClicks) * 100)),
  }));

  return (
    <div className="sales-intel-page">
      <div className="sales-intel-container">
        {/* Header Block */}
        <header className="intel-header">
          <div className="intel-badge-row">
            <span className="intel-system-badge">
              <span className="live-indicator" />
              Live Multi-Visitor Buyer Telemetry
            </span>
            <div style={{ display: 'flex', alignItems: 'center', gap: '0.6rem', flexWrap: 'wrap' }}>
              {[1, 7, 30].map((d) => (
                <button
                  key={d}
                  type="button"
                  className={`showcase-tab-btn ${days === d ? 'active' : ''}`}
                  onClick={() => setDays(d)}
                  style={{ padding: '0.35rem 0.75rem', fontSize: '0.75rem' }}
                >
                  {d === 1 ? '24 Hours' : `Last ${d} Days`}
                </button>
              ))}
              <button
                type="button"
                className="reset-session-btn"
                onClick={() => fetchIntel(days, true)}
                disabled={loading}
                title="Refresh multi-visitor telemetry"
                style={{ padding: '0.35rem 0.75rem', fontSize: '0.75rem' }}
              >
                {loading ? 'Syncing…' : 'Refresh ↻'}
              </button>
              <span className="intel-posthog-link" title="Session Replays and PII are disabled on this public view">
                <span>Anonymized · Replays Private</span>
              </span>
            </div>
          </div>

          <h1 className="intel-title">Interactive Sales & Buyer Intent Feed</h1>
          <p className="intel-subtitle">
            Aggregated real visitor sessions, zone dwell times, and tailored pitch briefs from across your architectural
            showcases over the selected timeframe. Session recordings remain strictly private.
          </p>
        </header>

        {/* Real KPI Cards */}
        <div className="intel-metrics-grid">
          <div className="metric-card">
            <div className="metric-label">Visitor Sessions ({days}d)</div>
            <div className="metric-value">
              {loading && !intelData ? '…' : `${summary.totalSessions || 0} Visitors`}
            </div>
            <div className="metric-hint">
              {summary.interactiveSessions || 0} with interactive 3D engagement
            </div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Cumulative 3D Dwell</div>
            <div className="metric-value">
              {loading && !intelData ? '…' : formatDuration(summary.totalDwellSeconds || 0)}
            </div>
            <div className="metric-hint">Measured across active viewport zones</div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Top Conversion Amenity</div>
            <div className="metric-value">
              {summary.topZone || sortedHotzones[0]?.name || '--'}
            </div>
            <div className="metric-hint">
              {summary.topZoneClicks ? `${summary.topZoneClicks} clicks recorded` : 'Awaiting 3D zone clicks'}
            </div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Avg. First Interaction (TTFI)</div>
            <div className="metric-value">
              {summary.avgTtfiSeconds ? `${summary.avgTtfiSeconds}s` : '--'}
            </div>
            <div className="metric-hint">Speed to first pin or zone click</div>
          </div>
        </div>

        {/* Showcase Switcher Bar */}
        <div className="showcase-selector-bar">
          <div className="showcase-tabs">
            <button
              type="button"
              className={`showcase-tab-btn ${activeShowcase === 'all' ? 'active' : ''}`}
              onClick={() => setActiveShowcase('all')}
            >
              All Showcases
            </button>
            <button
              type="button"
              className={`showcase-tab-btn ${activeShowcase === 'rudra' ? 'active' : ''}`}
              onClick={() => setActiveShowcase('rudra')}
            >
              Rudra 24-Acre Township
            </button>
            <button
              type="button"
              className={`showcase-tab-btn ${activeShowcase === 'workspace' ? 'active' : ''}`}
              onClick={() => setActiveShowcase('workspace')}
            >
              Corporate Workspace Zones
            </button>
          </div>
          <span className="filter-badge">
            Window: <strong>{days === 1 ? 'Last 24 Hours' : `Last ${days} Days`}</strong>
          </span>
        </div>

        {/* Main Grid: Leads on Left, Heatmap on Right */}
        <div className="intel-main-layout">
          {/* Column 1: Prospective Buyer Leads */}
          <div className="intel-leads-column">
            <div className="intel-column-header">
              <h2 className="intel-column-title">
                Incoming Buyer Telemetry
                <span className="counter-pill">{leads.length} visitor{leads.length === 1 ? '' : 's'}</span>
              </h2>
            </div>

            {errorMsg && (
              <div className="live-empty-prompt" style={{ padding: '1.5rem', marginBottom: '1.5rem', textAlign: 'center' }}>
                <p className="live-prompt-text" style={{ margin: 0 }}>{errorMsg}</p>
              </div>
            )}

            {!loading && leads.length === 0 ? (
              <div className="live-empty-prompt" style={{ padding: '2rem 1.5rem', textAlign: 'center', display: 'flex', flexDirection: 'column', alignItems: 'center' }}>
                <span style={{ fontSize: '2rem', marginBottom: '0.75rem' }}>📡</span>
                <h3 style={{ fontSize: '1.1rem', margin: '0 0 0.5rem 0', color: '#fff' }}>
                  No Visitor Sessions in Last {days === 1 ? '24 Hours' : `${days} Days`}
                </h3>
                <p className="live-prompt-text" style={{ maxWidth: '480px', marginBottom: '1.25rem', textAlign: 'center' }}>
                  Try expanding the timeframe to <strong>Last 7 Days</strong> or <strong>Last 30 Days</strong>, or inspect one of the showcases directly.
                </p>
                <NavLink to="/project/rudra" className="live-prompt-link" style={{ padding: '0.6rem 1.25rem', fontSize: '0.85rem' }}>
                  Open Rudra Masterplan →
                </NavLink>
              </div>
            ) : (
              <div className="leads-list">
                {leads.map((lead) => {
                  const copy = buildLeadCopy(lead);
                  const maxZoneDwell = Math.max(
                    1,
                    ...(lead.zones || []).map((z) => z.dwellSeconds || z.clicks || 1)
                  );

                  return (
                    <div key={lead.id + lead.lastSeen} className="lead-card real-live-lead">
                      <div className="lead-card-header">
                        <div className="lead-id-group">
                          <span className="lead-id">
                            {lead.id}
                            <span className="real-live-badge">
                              {lead.showcase}
                            </span>
                            <span className={`intent-badge intent-${lead.intent}`}>
                              {lead.intent === 'high' ? '🔥 High Intent' : (lead.intent === 'warm' ? '⚡ Warm Intent' : '🧭 Exploring')} ({lead.score}/100)
                            </span>
                          </span>
                          <span className="lead-meta">
                            {lead.location} · {lead.device} · {formatRelativeTime(lead.lastSeen)}
                          </span>
                        </div>
                      </div>

                      <div className="lead-stat-chips">
                        <span className="stat-chip">📄 Pages: {lead.pageviews}</span>
                        {lead.dwellSeconds > 0 && <span className="stat-chip">⏱ Dwell: {formatDuration(lead.dwellSeconds)}</span>}
                        {lead.pinsClicked > 0 && <span className="stat-chip">📍 Pins: {lead.pinsClicked}</span>}
                        {lead.viewSwitches > 0 && <span className="stat-chip">👁 Angles: {lead.viewSwitches}</span>}
                        {lead.fullscreenCount > 0 && <span className="stat-chip">⛶ Fullscreen</span>}
                        {lead.ttfiSeconds && <span className="stat-chip">⚡ TTFI: {lead.ttfiSeconds}s</span>}
                      </div>

                      {lead.paths && lead.paths.length > 0 && (
                        <div style={{ display: 'flex', flexWrap: 'wrap', gap: '0.4rem', marginBottom: '0.85rem' }}>
                          {lead.paths.map((p) => (
                            <span
                              key={p}
                              style={{
                                fontSize: '0.7rem',
                                fontFamily: 'var(--font-mono)',
                                padding: '0.2rem 0.5rem',
                                background: 'rgba(255,255,255,0.06)',
                                border: '1px solid rgba(255,255,255,0.1)',
                                borderRadius: '3px',
                                color: '#d1d5db',
                              }}
                            >
                              {p}
                            </span>
                          ))}
                        </div>
                      )}

                      {lead.zones && lead.zones.length > 0 && (
                        <div className="dwell-breakdown">
                          <div className="breakdown-title">Amenity Attention Breakdown</div>
                          {lead.zones.slice(0, 5).map((z) => {
                            const metric = z.dwellSeconds > 0 ? z.dwellSeconds : z.clicks;
                            const pct = Math.min(100, Math.max(12, Math.round((metric / maxZoneDwell) * 100)));
                            return (
                              <div key={z.name} className="dwell-bar-item">
                                <div className="dwell-bar-meta">
                                  <span>{z.name}</span>
                                  <span>
                                    {z.dwellSeconds > 0 ? formatDuration(z.dwellSeconds) : ''}
                                    {z.dwellSeconds > 0 && z.clicks > 0 ? ' · ' : ''}
                                    {z.clicks > 0 ? `${z.clicks} click${z.clicks > 1 ? 's' : ''}` : ''}
                                  </span>
                                </div>
                                <div className="dwell-bar-track">
                                  <div className="dwell-bar-fill live-fill" style={{ width: `${pct}%` }} />
                                </div>
                              </div>
                            );
                          })}
                        </div>
                      )}

                      <div className="pitch-strategy-box live-strategy">
                        <div className="strategy-header live-header">
                          <span>🎯 Tailored Sales Call Brief</span>
                        </div>
                        <p className="strategy-text">{copy.pitch}</p>
                      </div>

                      <div className="lead-actions">
                        <button
                          type="button"
                          className={`action-btn ${copiedId === `wa-${lead.id}` ? 'copied' : ''}`}
                          onClick={() => handleCopy(copy.whatsapp, `wa-${lead.id}`)}
                        >
                          {copiedId === `wa-${lead.id}` ? '✓ Copied Pitch' : '💬 Copy WhatsApp Pitch'}
                        </button>
                        <button
                          type="button"
                          className={`action-btn ${copiedId === `crm-${lead.id}` ? 'copied' : ''}`}
                          onClick={() => handleCopy(copy.crm, `crm-${lead.id}`)}
                        >
                          {copiedId === `crm-${lead.id}` ? '✓ Copied CRM' : '📋 Copy CRM Note'}
                        </button>
                      </div>
                    </div>
                  );
                })}
              </div>
            )}
          </div>

          {/* Column 2: Hot Zone Leaderboard & Developer Advice */}
          <div className="intel-hotzone-column">
            <div className="intel-column-header">
              <h2 className="intel-column-title">
                {activeShowcase === 'rudra'
                  ? 'Township Hot Zones'
                  : (activeShowcase === 'workspace' ? 'Workspace Hot Zones' : 'Combined Hot Zones')}
              </h2>
            </div>

            <div className="hotzone-card">
              {sortedHotzones.length === 0 ? (
                <p style={{ color: '#9ca3af', fontSize: '0.8rem', margin: 0, textAlign: 'center', padding: '1rem 0' }}>
                  No 3D zone interactions recorded in this window yet.
                </p>
              ) : (
                <div className="hotzone-list">
                  {sortedHotzones.map((zone) => (
                    <div key={zone.name} className="hotzone-item">
                      <span className="hotzone-rank">#{zone.rank}</span>
                      <div className="hotzone-content">
                        <div className="hotzone-meta">
                          <span className="hotzone-name">{zone.name}</span>
                          <span className="hotzone-stat">{zone.dwell} · {zone.clicks} clicks</span>
                        </div>
                        <div className="hotzone-bar-track">
                          <div className="hotzone-bar-fill live-fill" style={{ width: `${zone.pct}%` }} />
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>

            {/* Strategic Marketing Advice */}
            <div className="developer-insight-card">
              <div className="insight-badge">💡 Strategic Marketing Insight</div>
              <p className="insight-text">
                {sortedHotzones.length > 0
                  ? `Across all visitors in the last ${days} day${days > 1 ? 's' : ''}, ${sortedHotzones[0].name} leads with ${sortedHotzones[0].clicks} clicks (${sortedHotzones[0].dwell}). Feature this space prominently in follow-up brochures and WhatsApp decks.`
                  : 'Once visitors interact with 3D masterplan pins or workspace zones, this panel ranks your highest-converting spaces across all sessions.'}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
