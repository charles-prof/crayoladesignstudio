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
    ]);
})->name('home');

Route::get('/portfolio', function (CanonicalPortfolioData $data) {
    $projects = $data->projects();

    return view('work', [
        'content' => $data->siteContent(),
        'projects' => $projects['projects'],
        'categories' => $projects['categories'],
        'pageTitle' => 'Selected Works — Architectural Portfolio | Crayola Design Studio',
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

    return view('project', [
        'content' => $data->siteContent(),
        'project' => $project,
        'nextProject' => $found['next'],
        'pageTitle' => $title,
    ]);
})->name('project');

Route::get('/about', function (CanonicalPortfolioData $data) {
    return view('about', [
        'content' => $data->siteContent(),
        'pageTitle' => 'About the Studio | Crayola Design Studio',
    ]);
})->name('about');

Route::get('/services', function (CanonicalPortfolioData $data) {
    return view('services', [
        'content' => $data->siteContent(),
        'pageTitle' => 'Architecture, Interior & 3D ArchViz Services | Crayola Design Studio',
    ]);
})->name('services');

Route::get('/contact', function (CanonicalPortfolioData $data) {
    return view('contact', [
        'content' => $data->siteContent(),
        'pageTitle' => 'Direct Studio Concierge & Consultations | Crayola Design Studio',
    ]);
})->name('contact');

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
