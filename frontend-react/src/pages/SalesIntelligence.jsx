import { useState, useEffect } from 'react';
import { NavLink } from 'react-router-dom';

/**
 * SalesIntelligence — Proprietary Live Lead & Buyer Intent Portal
 * 
 * Translates interactive 3D spatial exploration into high-converting sales calls
 * for real estate developers and commercial leasing agencies.
 * 
 * Features:
 * - Real-time browser telemetry capture (shows the actual user session)
 * - AI Sales Call Pitch Strategy dynamically generated based on top dwell time
 * - One-click WhatsApp pitch & CRM note generation
 * - Township / Office Hot Zone rankings
 */
export default function SalesIntelligence() {
  const [activeShowcase, setActiveShowcase] = useState('rudra'); // 'rudra' | 'workspace'
  const [copiedId, setCopiedId] = useState(null);
  const [liveSession, setLiveSession] = useState(null);

  // Load real-time session captured in this browser
  useEffect(() => {
    const loadSession = () => {
      try {
        const raw = localStorage.getItem('cds_live_session');
        if (raw) setLiveSession(JSON.parse(raw));
      } catch {
        // Ignore
      }
    };
    loadSession();

    const handleUpdate = (e) => {
      if (e.detail) setLiveSession(e.detail);
    };

    window.addEventListener('cds:live_session_update', handleUpdate);
    window.addEventListener('storage', loadSession);
    return () => {
      window.removeEventListener('cds:live_session_update', handleUpdate);
      window.removeEventListener('storage', loadSession);
    };
  }, []);

  const handleCopy = (text, id) => {
    navigator.clipboard.writeText(text);
    setCopiedId(id);
    setTimeout(() => setCopiedId(null), 2500);
  };

  const handleResetLiveSession = () => {
    try {
      localStorage.removeItem('cds_live_session');
      setLiveSession(null);
    } catch {
      // Ignore
    }
  };

  // Check if live interactions exist in this browser
  const hasLiveInteractions = Boolean(
    liveSession && (
      (liveSession.pinsClicked && liveSession.pinsClicked.length > 0) ||
      (liveSession.zoneDwells && Object.keys(liveSession.zoneDwells).length > 0) ||
      liveSession.viewSwitches > 0 ||
      liveSession.fullscreenCount > 0
    )
  );

  // Derive dynamic real live card data from real browser telemetry
  let liveCardData = null;
  if (hasLiveInteractions) {
    const totalDwellSeconds = Object.values(liveSession.zoneDwells || {}).reduce((acc, s) => acc + s, 0) || 12;

    const sortedZones = Object.entries(liveSession.zoneDwells || {})
      .sort((a, b) => b[1] - a[1])
      .map(([name, sec]) => ({
        name,
        time: sec >= 60 ? `${Math.floor(sec / 60)}m ${sec % 60}s` : `${sec}s`,
        pct: Math.min(100, Math.round((sec / totalDwellSeconds) * 100)),
      }));

    const dwellBars = sortedZones.length > 0
      ? sortedZones
      : (liveSession.pinsClicked || []).map((p) => ({
          name: p.name,
          time: `${p.count} click${p.count > 1 ? 's' : ''}`,
          pct: Math.round(100 / (liveSession.pinsClicked.length || 1)),
        }));

    // Dynamic Intent Score
    let score = 65;
    if (liveSession.ttfi && liveSession.ttfi < 3) score += 10;
    if (liveSession.pinsClicked && liveSession.pinsClicked.length >= 3) score += 15;
    if (liveSession.viewSwitches >= 2) score += 10;
    if (liveSession.fullscreenCount >= 1) score += 15;
    if (totalDwellSeconds > 40) score += 10;
    score = Math.min(98, score);

    const intent = score >= 85 ? 'high' : (score >= 70 ? 'warm' : 'cool');
    const topZoneName = sortedZones[0]?.name || liveSession.pinsClicked[0]?.name || 'the primary layout';
    const totalDwellText = totalDwellSeconds >= 60 
      ? `${Math.floor(totalDwellSeconds / 60)}m ${totalDwellSeconds % 60}s` 
      : `${totalDwellSeconds}s`;

    const pitch = `Real-time Telemetry: Prospect spent ${totalDwellText} actively inspecting ${topZoneName}${liveSession.viewSwitches > 0 ? ` (switched angles ${liveSession.viewSwitches} times)` : ''}${liveSession.fullscreenCount > 0 ? ' and expanded into fullscreen visual immersion' : ''}. Sales Recommendation: Open the call focusing specifically on ${topZoneName} architectural finishes and lifestyle connectivity. Offer to share full-resolution elevation drawings for this specific zone.`;

    const whatsapp = `Hello! Thank you for inspecting the ${liveSession.showcase || 'interactive 3D presentation'} on our site. I noticed you spent significant time examining ${topZoneName}. We have exclusive high-resolution renders and dimensioned layout plans for this exact space. When would be a great time for a brief 5-minute call?`;

    const crm = `Live Session Lead: Primary interest in ${topZoneName} (${totalDwellText} dwell time, ${liveSession.pinsClicked?.length || 0} pins inspected, ${liveSession.viewSwitches} angle switches). Intent Score: ${score}/100. Pitch ${topZoneName}.`;

    liveCardData = {
      id: liveSession.sessionId || 'LEAD-LIVE',
      location: `Your Active Device (${liveSession.device || 'Browser'})`,
      timeAgo: 'Just now · Live Telemetry',
      score,
      intent,
      stats: {
        duration: totalDwellText,
        pins: liveSession.pinsClicked?.length || 0,
        views: liveSession.viewSwitches || 0,
        fullscreen: (liveSession.fullscreenCount || 0) > 0,
        ttfi: liveSession.ttfi ? `${liveSession.ttfi}s` : 'Instant',
      },
      dwellBars,
      pitch,
      whatsapp,
      crm,
      isRealLive: true,
    };
  }

  // Pre-loaded Demonstration Leads (Rudra Township)
  const rudraLeads = [
    {
      id: 'LEAD-8492',
      location: 'San Jose, CA (NRI Prospect) · Mobile',
      timeAgo: '4 mins ago',
      score: 94,
      intent: 'high',
      stats: { duration: '4m 12s', pins: 7, views: 5, fullscreen: true, ttfi: '1.8s' },
      dwellBars: [
        { name: 'Pin 09: Avenue Streetscapes', time: '2m 15s', pct: 54 },
        { name: 'Pin 02: Clubhouse & Lounge', time: '52s', pct: 21 },
        { name: 'Pin 01: Grand Entrance Arch', time: '35s', pct: 14 },
        { name: 'Pin 07: Central Park', time: '25s', pct: 10 },
      ],
      pitch: 'Lead is heavily captivated by modern row villa streetscapes, particularly evening & sunset lighting. Open by highlighting private carports, double-height living, and row villa privacy. Transition to the exclusive clubhouse lounge. Do not spend call time on the sports arena or temple.',
      whatsapp: 'Hi! Thank you for inspecting the 24-Acre Rudra Township 3D Masterplan. I noticed you spent significant time exploring our modern row villas along the tree-lined avenues and the executive clubhouse. I would love to share the exclusive floor plans and pricing for the corner row villa plots with private carports. When is a good time for a brief 5-minute call?',
      crm: 'Lead spent 4m 12s on Rudra Masterplan. Primary interest: Pin 09 Avenue Streetscapes (5 views inspected, fullscreen expanded). Secondary: Pin 02 Clubhouse. High intent score: 94/100. Recommended pitch: Lead with row villa architecture and sunset lighting.',
    },
    {
      id: 'LEAD-8487',
      location: 'Indiranagar, Bangalore · Desktop',
      timeAgo: '28 mins ago',
      score: 88,
      intent: 'high',
      stats: { duration: '3m 35s', pins: 5, views: 3, fullscreen: true, ttfi: '2.4s' },
      dwellBars: [
        { name: 'Pin 02: Clubhouse & Executive Lounge', time: '1m 45s', pct: 49 },
        { name: 'Pin 04: Swimming Pool & Deck', time: '55s', pct: 26 },
        { name: 'Pin 01: Grand Entrance Arch', time: '35s', pct: 16 },
      ],
      pitch: 'Lead values luxury hospitality, security, and weekend leisure amenities above all else. Highlight the triple-height glass clubhouse, private banquet facilities, and guarded illuminated cantilever entrance gate.',
      whatsapp: 'Hello! I noticed you were exploring the luxury amenities at Rudra Township—particularly the glass clubhouse and swimming pool deck. We are currently offering early-bird invitations for the private executive lounge preview. Would you like me to send you the amenity lookbook on WhatsApp?',
      crm: 'Lead focused 75% of session on Pin 02 Clubhouse and Pin 04 Swimming Pool. High intent: 88/100. Pitch hospitality and lifestyle concierge.',
    },
    {
      id: 'LEAD-8479',
      location: 'Coimbatore, Tamil Nadu · Tablet',
      timeAgo: '1 hr ago',
      score: 72,
      intent: 'warm',
      stats: { duration: '2m 10s', pins: 4, views: 1, fullscreen: false, ttfi: '3.1s' },
      dwellBars: [
        { name: 'Pin 07: Central Park & Promenade', time: '1m 15s', pct: 58 },
        { name: 'Pin 06: Temple Sanctuary', time: '35s', pct: 27 },
        { name: 'Pin 01: Grand Entrance Arch', time: '20s', pct: 15 },
      ],
      pitch: 'Lead is interested in green open spaces, serene environment, and spiritual proximity. Focus your pitch on the 3-acre central park, children play promenade, and peaceful temple sanctuary away from highway noise.',
      whatsapp: 'Namaste! Thanks for viewing the Rudra Township master layout. I saw you were checking out the central green park and temple sanctuary. We preserved over 35% of the land purely for green promenades. May I share the master plot layout map with you?',
      crm: 'Warm buyer interest in green space and temple zone. Pitch peaceful environment and family living.',
    },
  ];

  // Pre-loaded Demonstration Leads (Corporate Workspace)
  const workspaceLeads = [
    {
      id: 'LEAD-3912',
      location: 'Whitefield, Bangalore · Corporate Laptop',
      timeAgo: '12 mins ago',
      score: 96,
      intent: 'high',
      stats: { duration: '5m 02s', pins: 6, views: 4, fullscreen: true, ttfi: '1.5s' },
      dwellBars: [
        { name: '05 Executive Boardroom', time: '2m 45s', pct: 55 },
        { name: '04 Training Room', time: '1m 20s', pct: 26 },
        { name: '03 VP Leadership Suite', time: '40s', pct: 13 },
      ],
      pitch: 'Decision maker evaluating executive leadership and presentation facilities. Emphasize the 14-person boat-shaped conference table, acoustic ceiling baffles, and dual presentation screen integration. Mention immediate occupancy readiness.',
      whatsapp: 'Hello! Noticed you were inspecting our Executive Boardroom and Training Suites in the Corporate Workspace Explorer. We have complete acoustic and wiring specs ready for commercial leasing review. Would you like a walk-through PDF of the conference floorplate?',
      crm: 'Commercial Tenant Lead. High intent: 96/100. Focused on Executive Boardroom (cycled both angles) & Training Room. Ready for formal leasing proposal.',
    },
    {
      id: 'LEAD-3904',
      location: 'Electronic City, Bangalore · Mobile',
      timeAgo: '45 mins ago',
      score: 76,
      intent: 'warm',
      stats: { duration: '2m 30s', pins: 4, views: 2, fullscreen: false, ttfi: '2.8s' },
      dwellBars: [
        { name: '01 Reception Foyer', time: '1m 10s', pct: 47 },
        { name: '02 Manager Cabin', time: '50s', pct: 33 },
        { name: '06 Cafeteria & Pantry', time: '30s', pct: 20 },
      ],
      pitch: 'Client is focused on front-office brand prestige and mid-management space allocation. Lead with the warm architectural reception desk and modular manager cabin finishes.',
      whatsapp: 'Hi! Thanks for checking out the corporate workspace layout. I saw you were looking at the Reception and Manager Cabin designs. We have flexible floor partitions for scaling teams. Let me know if you would like layout dimensions!',
      crm: 'Warm commercial interest in Reception and Manager cabins. Follow up with team density numbers.',
    },
  ];

  const demoLeads = activeShowcase === 'rudra' ? rudraLeads : workspaceLeads;
  // If real live session exists, put it right at the top of the feed!
  const currentLeads = liveCardData ? [liveCardData, ...demoLeads] : demoLeads;

  // Hot Zones Ranking
  const rudraHotZones = [
    { rank: '01', name: 'Avenue Streetscapes (5 Views)', pct: 44, clicks: 198, dwell: '2m 12s avg' },
    { rank: '02', name: 'Club House & Executive Lounge', pct: 26, clicks: 134, dwell: '1m 05s avg' },
    { rank: '03', name: 'Grand Entrance Arch', pct: 14, clicks: 88, dwell: '38s avg' },
    { rank: '04', name: 'Central Park & Play Promenade', pct: 9, clicks: 54, dwell: '28s avg' },
    { rank: '05', name: 'Swimming Pool & Sun Deck', pct: 5, clicks: 42, dwell: '22s avg' },
    { rank: '06', name: 'Township Temple Sanctuary', pct: 2, clicks: 18, dwell: '14s avg' },
  ];

  const workspaceHotZones = [
    { rank: '01', name: 'Executive Boardroom', pct: 46, clicks: 162, dwell: '2m 30s avg' },
    { rank: '02', name: 'Interactive Training Room', pct: 25, clicks: 96, dwell: '1m 15s avg' },
    { rank: '03', name: 'Reception & Visitor Foyer', pct: 15, clicks: 68, dwell: '45s avg' },
    { rank: '04', name: 'VP Leadership Suite', pct: 9, clicks: 44, dwell: '35s avg' },
    { rank: '05', name: 'Manager Cabins & Workstations', pct: 5, clicks: 28, dwell: '20s avg' },
  ];

  const currentHotZones = activeShowcase === 'rudra' ? rudraHotZones : workspaceHotZones;

  return (
    <div className="sales-intel-page">
      <div className="sales-intel-container">
        {/* Header Block */}
        <header className="intel-header">
          <div className="intel-badge-row">
            <span className="intel-system-badge">
              <span className="live-indicator" />
              Live Sales Intelligence Portal
            </span>
            <a
              href="https://us.posthog.com/project/758824"
              target="_blank"
              rel="noopener noreferrer"
              className="intel-posthog-link"
              title="Open Live PostHog Session Recordings & Heatmaps"
            >
              <span>PostHog Connected (US Cloud: #758824)</span>
              <span>↗</span>
            </a>
          </div>

          <h1 className="intel-title">Interactive Sales & Buyer Intent Feed</h1>
          <p className="intel-subtitle">
            Real-time behavioral telemetry for developers and leasing brokers. Knowing exactly which 3D renders,
            angles, and amenities prospective buyers inspect turns cold outreach into high-converting sales calls.
          </p>
        </header>

        {/* Executive KPI Cards */}
        <div className="intel-metrics-grid">
          <div className="metric-card">
            <div className="metric-label">High-Intent Leads Today</div>
            <div className="metric-value">18 Hot Leads</div>
            <div className="metric-hint">Dwell &gt; 2 mins + multi-angle inspect</div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Avg. 3D Inspection Dwell</div>
            <div className="metric-value">3m 48s</div>
            <div className="metric-hint">4.2x higher than static brochure PDFs</div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Top Conversion Amenity</div>
            <div className="metric-value">{activeShowcase === 'rudra' ? 'Avenue Streetscapes' : 'Executive Boardroom'}</div>
            <div className="metric-hint">{activeShowcase === 'rudra' ? '44% of total attention time' : '46% of total attention time'}</div>
          </div>
          <div className="metric-card">
            <div className="metric-label">Avg. Time-To-First-Click</div>
            <div className="metric-value">2.1s (TTFI)</div>
            <div className="metric-hint">Validates intuitive, zero-friction UI</div>
          </div>
        </div>

        {/* Showcase Switcher Bar */}
        <div className="showcase-selector-bar">
          <div className="showcase-tabs">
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
            Filtering by: <strong>{activeShowcase === 'rudra' ? 'Residential Masterplan' : 'Commercial Interior'}</strong>
          </span>
        </div>

        {/* Main Grid: Leads on Left, Heatmap on Right */}
        <div className="intel-main-layout">
          {/* Column 1: Prospective Buyer Leads */}
          <div className="intel-leads-column">
            <div className="intel-column-header">
              <h2 className="intel-column-title">
                Incoming Buyer Telemetry
                <span className="counter-pill">{currentLeads.length} active leads</span>
              </h2>
            </div>

            {/* Prompt to Test Live Browser Telemetry if none recorded yet */}
            {!hasLiveInteractions && (
              <div className="live-empty-prompt" style={{ marginBottom: '1.5rem' }}>
                <p className="live-prompt-text">
                  ⚡ <strong>Test Live Telemetry:</strong> Open the 24-Acre Rudra Masterplan or Corporate Workspace in your browser and click any 2 pins. Return here to see your <strong>real-time visitor card and AI pitch strategy</strong> generated live!
                </p>
                <NavLink to="/project/rudra-township" className="live-prompt-link">
                  Open Rudra Masterplan →
                </NavLink>
              </div>
            )}

            <div className="leads-list">
              {currentLeads.map((lead) => {
                const isReal = Boolean(lead.isRealLive);
                return (
                  <div key={lead.id} className={`lead-card ${isReal ? 'real-live-lead' : ''}`}>
                    {/* Lead Header */}
                    <div className="lead-card-header">
                      <div className="lead-id-group">
                        <span className="lead-id">
                          {lead.id}
                          {isReal && (
                            <span className="real-live-badge">
                              <span className="live-indicator" style={{ width: '6px', height: '6px' }} />
                              Real-Time Browser Session
                            </span>
                          )}
                          <span className={`intent-badge intent-${lead.intent}`}>
                            {lead.intent === 'high' ? '🔥 High Intent' : '⚡ Warm Intent'} ({lead.score}/100)
                          </span>
                        </span>
                        <span className="lead-meta">{lead.location} · {lead.timeAgo}</span>
                      </div>

                      {isReal && (
                        <button
                          type="button"
                          className="reset-session-btn"
                          onClick={handleResetLiveSession}
                          title="Clear current local session to test fresh"
                        >
                          Clear Session ↺
                        </button>
                      )}
                    </div>

                    {/* Stat Chips */}
                    <div className="lead-stat-chips">
                      <span className="stat-chip">⏱ Total Dwell: {lead.stats.duration}</span>
                      <span className="stat-chip">📍 Pins Inspected: {lead.stats.pins}</span>
                      <span className="stat-chip">👁 Angles Cycled: {lead.stats.views}</span>
                      {lead.stats.fullscreen && <span className="stat-chip">⛶ Fullscreen Immersion</span>}
                      <span className="stat-chip">⚡ TTFI: {lead.stats.ttfi}</span>
                    </div>

                    {/* Attention Breakdown Bars */}
                    <div className="dwell-breakdown">
                      <div className="breakdown-title">
                        {isReal ? 'Your Real Amenity Dwell Breakdown' : 'Amenity Attention Breakdown'}
                      </div>
                      {lead.dwellBars.map((bar, bIdx) => (
                        <div key={bIdx} className="dwell-bar-item">
                          <div className="dwell-bar-meta">
                            <span>{bar.name}</span>
                            <span>{bar.time} ({bar.pct}%)</span>
                          </div>
                          <div className="dwell-bar-track">
                            <div
                              className={`dwell-bar-fill ${isReal ? 'live-fill' : ''}`}
                              style={{ width: `${bar.pct}%` }}
                            />
                          </div>
                        </div>
                      ))}
                    </div>

                    {/* Pitch Strategy Box (The Cheat Sheet) */}
                    <div className={`pitch-strategy-box ${isReal ? 'live-strategy' : ''}`}>
                      <div className={`strategy-header ${isReal ? 'live-header' : ''}`}>
                        <span>🎯 {isReal ? 'Live Generated Sales Call Strategy' : 'Recommended Sales Call Strategy'}</span>
                      </div>
                      <p className="strategy-text">{lead.pitch}</p>
                    </div>

                    {/* Action Buttons */}
                    <div className="lead-actions">
                      <button
                        type="button"
                        className={`action-btn ${copiedId === `wa-${lead.id}` ? 'copied' : ''}`}
                        onClick={() => handleCopy(lead.whatsapp, `wa-${lead.id}`)}
                      >
                        {copiedId === `wa-${lead.id}` ? '✓ Copied Pitch' : '💬 Copy WhatsApp Pitch'}
                      </button>
                      <button
                        type="button"
                        className={`action-btn ${copiedId === `crm-${lead.id}` ? 'copied' : ''}`}
                        onClick={() => handleCopy(lead.crm, `crm-${lead.id}`)}
                      >
                        {copiedId === `crm-${lead.id}` ? '✓ Copied CRM' : '📋 Copy CRM Note'}
                      </button>
                      <a
                        href="https://us.posthog.com/project/758824/replay"
                        target="_blank"
                        rel="noopener noreferrer"
                        className="action-btn btn-call"
                      >
                        🎬 Watch Session Replay ↗
                      </a>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {/* Column 2: Hot Zone Leaderboard & Developer Advice */}
          <div className="intel-hotzone-column">
            <div className="intel-column-header">
              <h2 className="intel-column-title">
                {activeShowcase === 'rudra' ? 'Township Hot Zones' : 'Workspace Hot Zones'}
              </h2>
            </div>

            <div className="hotzone-card">
              <div className="hotzone-list">
                {currentHotZones.map((zone) => (
                  <div key={zone.rank} className="hotzone-item">
                    <span className="hotzone-rank">#{zone.rank}</span>
                    <div className="hotzone-content">
                      <div className="hotzone-meta">
                        <span className="hotzone-name">{zone.name}</span>
                        <span className="hotzone-stat">{zone.dwell} · {zone.clicks} clicks</span>
                      </div>
                      <div className="hotzone-bar-track">
                        <div className="hotzone-bar-fill" style={{ width: `${zone.pct}%` }} />
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Developer Strategic Marketing Advice */}
            <div className="developer-insight-card">
              <div className="insight-badge">💡 Strategic Marketing Insight</div>
              <p className="insight-text">
                {activeShowcase === 'rudra'
                  ? 'Prospect attention is overwhelmingly concentrated on the Avenue Streetscapes (44%) and Clubhouse (26%). When buying newspaper ads, highway billboards, or Meta/Google sponsored campaigns, lead with row villa twilight elevations rather than sports or temple renders to maximize inquiry conversion.'
                  : 'Commercial leasing prospects spend 46% of their interactive session inside the Executive Boardroom and Training Room. Emphasize acoustic ratings, video conference infrastructure, and boardroom seating in leasing proposals.'}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
