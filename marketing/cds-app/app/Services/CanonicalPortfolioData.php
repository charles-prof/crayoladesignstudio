<?php

namespace App\Services;

/**
 * Loads canonical Crayola Design Studio JSON exports from marketing/data/.
 *
 * Keeps the v4a Laravel + Livewire + Volt staging portal and the v4b
 * Alpine.js static preview synchronized to a single source of truth.
 */
class CanonicalPortfolioData
{
    /**
     * Resolve a JSON file path, preferring the bundled data/ folder for
     * standalone deploys (e.g. Plesk cds-deploy branch) and falling back
     * to the sibling marketing/data directory in the monorepo.
     */
    protected function dataPath(string $filename): string
    {
        $bundled = base_path('data/' . $filename);

        if (is_file($bundled)) {
            return $bundled;
        }

        return dirname(base_path()) . '/data/' . $filename;
    }

    /**
     * Safely decode a JSON file into an associative array.
     *
     * @return array<string, mixed>
     */
    protected function readJson(string $filename): array
    {
        $path = $this->dataPath($filename);

        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Return all exported portfolio projects and their category list.
     *
     * @return array{count: int, categories: array<int, string>, projects: array<int, array<string, mixed>>}
     */
    public function projects(): array
    {
        $data = $this->readJson('projects.json');
        $projects = is_array($data['projects'] ?? null) ? $data['projects'] : [];
        $categories = is_array($data['categories'] ?? null) ? $data['categories'] : [];

        return [
            'count' => count($projects),
            'categories' => $categories,
            'projects' => $projects,
        ];
    }

    /**
     * Find a single project by id or legacy alias.
     *
     * @return array{index: int, project: array<string, mixed>, next: array<string, mixed>}|null
     */
    public function findProject(string $slug): ?array
    {
        $all = $this->projects()['projects'];
        $count = count($all);

        foreach ($all as $index => $project) {
            $id = (string) ($project['id'] ?? '');
            $aliases = is_array($project['aliases'] ?? null) ? $project['aliases'] : [];

            if ($id === $slug || in_array($slug, $aliases, true)) {
                return [
                    'index' => $index,
                    'project' => $project,
                    'next' => $all[($index + 1) % $count],
                ];
            }
        }

        return null;
    }

    /**
     * Return exported site copy (hero, intro, about, process steps).
     *
     * @return array<string, mixed>
     */
    public function siteContent(): array
    {
        return $this->readJson('site_content.json');
    }

    /**
     * Return exported team roster entries for internal ops reference.
     *
     * @return array<int, array<string, mixed>>
     */
    public function teamRoster(): array
    {
        $data = $this->readJson('team_roster.json');

        if (array_is_list($data)) {
            return $data;
        }

        return is_array($data['team'] ?? null) ? $data['team'] : (is_array($data['members'] ?? null) ? $data['members'] : []);
    }
}
