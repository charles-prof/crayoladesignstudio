<?php

use App\Services\CanonicalPortfolioData;
use Illuminate\Support\Facades\Route;

Route::get('/', function (CanonicalPortfolioData $data) {
    $projects = $data->projects();

    return view('portfolio', [
        'content' => $data->siteContent(),
        'projectCount' => $projects['count'],
        'teamCount' => count($data->teamRoster()),
    ]);
});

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
