<?php
/**
 * Crayola Design Studio — Privacy-Safe PostHog Sales Intelligence Proxy
 *
 * Queries PostHog Cloud (Project #758824) via HogQL using server-side .posthog-secret.
 * Strictly strips raw session IDs, distinct IDs, IPs, and Session Replay links so
 * public dashboard viewers only see anonymized buyer intent & hot zone telemetry.
 */

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: private, max-age=60');
header('X-Robots-Tag: noindex, nofollow');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$allowedDays = [1, 7, 30];
$days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
if (!in_array($days, $allowedDays, true)) {
    $days = 7;
}

// Locate secret outside or protected by dotfile deny rule
$secretCandidates = [
    dirname(__DIR__) . '/.posthog-secret',
    dirname(__DIR__, 2) . '/.posthog-secret',
];
$apiKey = '';
foreach ($secretCandidates as $path) {
    if (is_file($path) && is_readable($path)) {
        $apiKey = trim((string)file_get_contents($path));
        if ($apiKey !== '') {
            break;
        }
    }
}

if ($apiKey === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Telemetry credentials unavailable']);
    exit;
}

// Serve 60-second file cache to stay snappy and respect PostHog query limits
$cacheFile = rtrim(sys_get_temp_dir(), '/') . "/cds_sales_intel_v1_{$days}d.json";
if (!isset($_GET['refresh']) && is_file($cacheFile) && (time() - filemtime($cacheFile)) < 60) {
    readfile($cacheFile);
    exit;
}

function runHogql(string $apiKey, string $query): ?array {
    $ch = curl_init('https://us.posthog.com/api/projects/758824/query/');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'query' => [
                'kind' => 'HogQLQuery',
                'query' => $query,
            ],
        ]),
    ]);

    $raw = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $code < 200 || $code >= 300) {
        return null;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? ($decoded['results'] ?? []) : null;
}

// 1. Query anonymized buyer sessions over the requested window (exclude /sales-intelligence self-views only if no project interaction)
$sessionsSql = "
SELECT
    properties.\$session_id AS sid,
    any(properties.\$geoip_city_name) AS city,
    any(properties.\$geoip_country_code) AS country,
    any(properties.\$device_type) AS device,
    max(timestamp) AS last_seen,
    min(timestamp) AS first_seen,
    countIf(event = '\$pageview') AS pageviews,
    groupUniqArray(8)(nullIf(properties.\$pathname, '')) AS paths,
    any(nullIf(properties.showcase, '')) AS showcase,
    sumIf(toFloatOrZero(toString(properties.duration_seconds)), event = 'zone_dwell_time') AS dwell_seconds,
    countIf(event IN ('pin_click_through', 'zone_click_through')) AS pins_clicked,
    countIf(event = 'view_switch') AS view_switches,
    countIf(event = 'fullscreen_depth' AND properties.action = 'expanded') AS fullscreen_count,
    minIf(toFloatOrZero(toString(properties.duration_seconds)), event = 'time_to_first_interaction') AS ttfi_seconds,
    groupArray(20)(
        if(
            event IN ('pin_click_through', 'zone_click_through', 'zone_dwell_time'),
            tuple(
                coalesce(nullIf(properties.feature_name, ''), nullIf(properties.zone_name, ''), ''),
                if(event = 'zone_dwell_time', toFloatOrZero(toString(properties.duration_seconds)), 0.0),
                if(event IN ('pin_click_through', 'zone_click_through'), 1, 0)
            ),
            tuple('', 0.0, 0)
        )
    ) AS zone_events
FROM events
WHERE timestamp >= now() - INTERVAL {$days} DAY
  AND properties.\$session_id IS NOT NULL
  AND properties.\$session_id != ''
GROUP BY sid
HAVING (pins_clicked > 0 OR dwell_seconds > 0 OR countIf(event = '\$pageview' AND properties.\$pathname NOT LIKE '/sales-intelligence%') > 0)
ORDER BY last_seen DESC
LIMIT 25
";

// 2. Query aggregated Hot Zones across all visitors in the window
$hotzonesSql = "
SELECT
    coalesce(nullIf(properties.feature_name, ''), nullIf(properties.zone_name, '')) AS zone_name,
    coalesce(nullIf(properties.showcase, ''), 'Rudra Township Masterplan') AS showcase,
    countIf(event IN ('pin_click_through', 'zone_click_through')) AS clicks,
    sumIf(toFloatOrZero(toString(properties.duration_seconds)), event = 'zone_dwell_time') AS dwell_seconds
FROM events
WHERE timestamp >= now() - INTERVAL {$days} DAY
  AND event IN ('pin_click_through', 'zone_click_through', 'zone_dwell_time')
  AND coalesce(nullIf(properties.feature_name, ''), nullIf(properties.zone_name, '')) IS NOT NULL
GROUP BY zone_name, showcase
ORDER BY clicks DESC, dwell_seconds DESC
LIMIT 20
";

$sessionRows = runHogql($apiKey, $sessionsSql);
$hotzoneRows = runHogql($apiKey, $hotzonesSql);

if ($sessionRows === null || $hotzoneRows === null) {
    http_response_code(502);
    echo json_encode(['error' => 'Failed to query PostHog analytics']);
    exit;
}

$leads = [];
foreach ($sessionRows as $row) {
    [$sid, $city, $country, $device, $lastSeen, $firstSeen, $pageviews, $paths, $showcase, $dwellSeconds, $pinsClicked, $viewSwitches, $fullscreenCount, $ttfiSeconds, $zoneEvents] = $row;

    // Anonymize session ID with one-way hash (never expose raw PostHog session_id or replay links)
    $anonCode = strtoupper(substr(hash('sha256', (string)$sid . '|crayola-intel-anon'), 0, 4));

    // Aggregate per-zone dwell/clicks for this visitor
    $zoneMap = [];
    if (is_array($zoneEvents)) {
        foreach ($zoneEvents as $ze) {
            if (!is_array($ze) || count($ze) < 3) continue;
            $zName = trim((string)$ze[0]);
            if ($zName === '') continue;
            if (!isset($zoneMap[$zName])) {
                $zoneMap[$zName] = ['name' => $zName, 'dwellSeconds' => 0, 'clicks' => 0];
            }
            $zoneMap[$zName]['dwellSeconds'] += (int)round((float)$ze[1]);
            $zoneMap[$zName]['clicks'] += (int)$ze[2];
        }
    }

    $zonesList = array_values($zoneMap);
    usort($zonesList, function ($a, $b) {
        if ($b['dwellSeconds'] !== $a['dwellSeconds']) {
            return $b['dwellSeconds'] <=> $a['dwellSeconds'];
        }
        return $b['clicks'] <=> $a['clicks'];
    });

    $dwellInt = (int)round((float)$dwellSeconds);
    $pinsInt = (int)$pinsClicked;
    $viewsInt = (int)$viewSwitches;
    $fullInt = (int)$fullscreenCount;
    $pvInt = (int)$pageviews;
    $ttfiVal = ($ttfiSeconds !== null && (float)$ttfiSeconds > 0) ? round((float)$ttfiSeconds, 1) : null;

    // Derive showcase label from paths if event showcase was null
    $cleanPaths = array_values(array_filter(is_array($paths) ? $paths : [], fn($p) => $p !== '' && $p !== null));
    $derivedShowcase = $showcase ?: 'Portfolio Exploration';
    if (!$showcase) {
        foreach ($cleanPaths as $p) {
            if (strpos($p, 'rudra') !== false) { $derivedShowcase = 'Rudra Township Masterplan'; break; }
            if (strpos($p, 'anthem') !== false) { $derivedShowcase = 'Anthem Villa Showcase'; break; }
            if (strpos($p, 'salzgitter') !== false) { $derivedShowcase = 'Salzgitter Corporate Showcase'; break; }
            if (strpos($p, 'santhosh') !== false) { $derivedShowcase = 'Santhosh Residence'; break; }
            if (strpos($p, 'commercial') !== false) { $derivedShowcase = 'Corporate Workspace Zones'; break; }
        }
    }

    // Intent score (0 - 98)
    $score = 45;
    if ($pvInt >= 2) $score += 10;
    if ($ttfiVal !== null && $ttfiVal <= 5) $score += 10;
    if ($pinsInt >= 1) $score += 10;
    if ($pinsInt >= 3) $score += 10;
    if ($viewsInt >= 2) $score += 8;
    if ($fullInt >= 1) $score += 10;
    if ($dwellInt >= 20) $score += 10;
    $score = min(98, $score);

    $locationParts = array_values(array_filter([$city ?: null, $country ?: null]));
    $locationLabel = count($locationParts) > 0 ? implode(', ', $locationParts) : 'Verified Visitor';

    $leads[] = [
        'id' => 'LEAD-' . $anonCode,
        'location' => $locationLabel,
        'device' => $device ?: 'Browser',
        'lastSeen' => $lastSeen,
        'firstSeen' => $firstSeen,
        'showcase' => $derivedShowcase,
        'paths' => $cleanPaths,
        'pageviews' => $pvInt,
        'dwellSeconds' => $dwellInt,
        'pinsClicked' => $pinsInt,
        'viewSwitches' => $viewsInt,
        'fullscreenCount' => $fullInt,
        'ttfiSeconds' => $ttfiVal,
        'score' => $score,
        'intent' => $score >= 80 ? 'high' : ($score >= 62 ? 'warm' : 'cool'),
        'zones' => $zonesList,
    ];
}

$hotzones = [];
foreach ($hotzoneRows as $row) {
    [$zName, $zShowcase, $zClicks, $zDwell] = $row;
    if (!$zName) continue;
    $hotzones[] = [
        'name' => $zName,
        'showcase' => $zShowcase ?: 'Rudra Township Masterplan',
        'clicks' => (int)$zClicks,
        'dwellSeconds' => (int)round((float)$zDwell),
    ];
}

$totalDwellAll = array_sum(array_column($leads, 'dwellSeconds'));
$interactiveLeads = array_values(array_filter($leads, fn($l) => $l['dwellSeconds'] > 0 || $l['pinsClicked'] > 0));
$ttfiValues = array_values(array_filter(array_column($leads, 'ttfiSeconds'), fn($v) => $v !== null));

$payload = json_encode([
    'days' => $days,
    'generatedAt' => gmdate('c'),
    'summary' => [
        'totalSessions' => count($leads),
        'interactiveSessions' => count($interactiveLeads),
        'totalDwellSeconds' => $totalDwellAll,
        'avgTtfiSeconds' => count($ttfiValues) > 0 ? round(array_sum($ttfiValues) / count($ttfiValues), 1) : null,
        'topZone' => $hotzones[0]['name'] ?? null,
        'topZoneClicks' => $hotzones[0]['clicks'] ?? 0,
    ],
    'leads' => $leads,
    'hotzones' => $hotzones,
], JSON_UNESCAPED_SLASHES);

@file_put_contents($cacheFile, $payload);
echo $payload;
