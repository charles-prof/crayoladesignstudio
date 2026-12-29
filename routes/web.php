<?php

use App\Services\CanonicalPortfolioData;
use Illuminate\Support\Facades\Route;

Route::get('/', function (CanonicalPortfolioData $data) {
    $projects = $data->projects();

    return view('home', [
        'content' => $data->siteContent(),
        'featuredProjects' => array_slice($projects['projects'], 0, 3),
        'allProjectsCount' => $projects['count'],
        'pageTitle' => 'Crayola Design Studio | Architectural Visualization',
        'pageDescription' => 'Premier architectural 3D visualization, luxury villa interiors, and interactive masterplans across Bangalore and Trichy.',
    ]);
})->name('home');

Route::get('/portfolio', function (CanonicalPortfolioData $data) {
    $projects = $data->projects();

    return view('work', [
        'content' => $data->siteContent(),
        'projects' => $projects['projects'],
        'categories' => $projects['categories'],
        'pageTitle' => 'Selected Works — Architectural Portfolio | Crayola Design Studio',
        'pageDescription' => 'Explore curated luxury residences, exterior elevations, commercial interiors, and interactive 3D masterplans by Crayola Design Studio.',
    ]);
})->name('portfolio');

Route::redirect('/work', '/portfolio', 301);
Route::redirect('/projects', '/portfolio', 301);

Route::get('/project/{slug}', function (string $slug, CanonicalPortfolioData $data) {
    $found = $data->findProject($slug);

    if ($found === null) {
        return redirect()->route('portfolio');
    }

    $project = $found['project'];
    $title = ($project['title'] ?? 'Project') . ' — ' . ($project['location'] ?? 'India') . ' | Crayola Design Studio';
    $firstDesc = is_array($project['description'] ?? null) ? ($project['description'][0] ?? null) : null;
    $description = $firstDesc
        ? \Illuminate\Support\Str::limit($firstDesc, 152)
        : (($project['title'] ?? 'Project') . ' — architectural visualization and interior design by Crayola Design Studio in ' . ($project['location'] ?? 'South India') . '.');

    return view('project', [
        'content' => $data->siteContent(),
        'project' => $project,
        'nextProject' => $found['next'],
        'pageTitle' => $title,
        'pageDescription' => $description,
    ]);
})->name('project');

Route::get('/about', function (CanonicalPortfolioData $data) {
    return view('about', [
        'content' => $data->siteContent(),
        'pageTitle' => 'About the Studio | Crayola Design Studio',
        'pageDescription' => 'Meet Crayola Design Studio — architecture, interior styling, and photorealistic 3D visualization crafted across Bangalore and Trichy.',
    ]);
})->name('about');

Route::get('/services', function (CanonicalPortfolioData $data) {
    return view('services', [
        'content' => $data->siteContent(),
        'pageTitle' => 'Architecture, Interior & 3D ArchViz Services | Crayola Design Studio',
        'pageDescription' => '2D working blueprints, photorealistic 3D CGI visualization, turnkey interiors, and interactive VR walkthroughs.',
    ]);
})->name('services');

Route::get('/contact', function (CanonicalPortfolioData $data) {
    return view('contact', [
        'content' => $data->siteContent(),
        'pageTitle' => 'Direct Studio Concierge & Consultations | Crayola Design Studio',
        'pageDescription' => 'Start your architectural, interior, or 3D visualization project with Crayola Design Studio in Bangalore or Trichy.',
    ]);
})->name('contact');

Route::get('/sitemap.xml', function (CanonicalPortfolioData $data) {
    $base = 'https://crayoladesignstudio.com';
    $today = now()->toDateString();
    $urls = [
        ['loc' => $base . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => $base . '/portfolio', 'changefreq' => 'weekly', 'priority' => '0.9'],
        ['loc' => $base . '/services', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $base . '/about', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => $base . '/contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ];

    foreach ($data->projects()['projects'] as $project) {
        if (! empty($project['id'])) {
            $urls[] = [
                'loc' => $base . '/project/' . $project['id'],
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }
    }

    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($urls as $item) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
        $xml .= "    <lastmod>{$today}</lastmod>\n";
        $xml .= "    <changefreq>{$item['changefreq']}</changefreq>\n";
        $xml .= "    <priority>{$item['priority']}</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= "</urlset>\n";

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/api/health', function (CanonicalPortfolioData $data) {
    $projects = $data->projects();

    return response()->json([
        'status' => 'ok',
        'app' => 'cds.charnithi.com',
        'stage' => 'v4a-staging',
        'projects' => $projects['count'],
        'categories' => $projects['categories'],
        'team_entries' => count($data->teamRoster()),
    ]);
});
