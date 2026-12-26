<?php

use App\Services\CanonicalPortfolioData;
use function Livewire\Volt\{computed, state};

state([
    'activeCategory' => 'all',
    'selectedId' => null,
]);

/**
 * Load canonical exported portfolio dataset once per request lifecycle.
 */
$dataset = computed(function () {
    return app(CanonicalPortfolioData::class)->projects();
});

/**
 * Filter projects by the active category tab.
 */
$filteredProjects = computed(function () {
    $projects = $this->dataset['projects'];

    if ($this->activeCategory === 'all') {
        return $projects;
    }

    return array_values(array_filter(
        $projects,
        fn (array $project): bool => ($project['category'] ?? '') === $this->activeCategory
    ));
});

/**
 * Resolve the currently selected project for the in-flow detail panel.
 */
$selectedProject = computed(function () {
    if (! $this->selectedId) {
        return null;
    }

    foreach ($this->dataset['projects'] as $project) {
        if (($project['id'] ?? null) === $this->selectedId) {
            return $project;
        }
    }

    return null;
});

/**
 * Update the active category filter and clear stale selections if hidden.
 */
$selectCategory = function (string $category): void {
    $this->activeCategory = $category;
    $this->selectedId = null;
};

/**
 * Toggle the selected project inside the mobile-safe in-flow panel.
 */
$selectProject = function (string $projectId): void {
    $this->selectedId = $this->selectedId === $projectId ? null : $projectId;
};

/**
 * Close the in-flow detail panel.
 */
$clearSelection = function (): void {
    $this->selectedId = null;
};

$formatCategory = fn (string $category): string => match ($category) {
    '3d-viz' => '3D Viz',
    'exterior' => 'Exterior',
    'interior' => 'Interior',
    default => ucfirst(str_replace('-', ' ', $category)),
};

?>

<div>
    <div class="section-head">
        <div>
            <p class="eyebrow">SELECTED ARCHIVE</p>
            <h2 class="section-title">Portfolio</h2>
        </div>

        <div class="filter-row" role="tablist" aria-label="Filter projects by category">
            <button
                type="button"
                class="filter-btn {{ $activeCategory === 'all' ? 'is-active' : '' }}"
                wire:click="selectCategory('all')"
            >
                All ({{ $this->dataset['count'] }})
            </button>

            @foreach ($this->dataset['categories'] as $category)
                <button
                    type="button"
                    class="filter-btn {{ $activeCategory === $category ? 'is-active' : '' }}"
                    wire:click="selectCategory('{{ $category }}')"
                >
                    {{ $this->formatCategory($category) }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="project-grid">
        @foreach ($this->filteredProjects as $project)
            <article
                wire:key="project-{{ $project['id'] }}"
                class="project-card {{ $selectedId === $project['id'] ? 'is-selected' : '' }}"
                wire:click="selectProject('{{ $project['id'] }}')"
                tabindex="0"
                role="button"
                aria-expanded="{{ $selectedId === $project['id'] ? 'true' : 'false' }}"
            >
                <div class="card-body">
                    <div class="card-top">
                        <span class="eyebrow">{{ $this->formatCategory($project['category'] ?? '') }}</span>
                        <span class="year">{{ $project['year'] ?? '' }}</span>
                    </div>
                    <h3 class="card-title">{{ $project['title'] ?? 'Untitled Project' }}</h3>
                    <p class="card-meta">
                        {{ $project['location'] ?? 'South India' }}@if (!empty($project['area'])) · {{ $project['area'] }}@endif
                    </p>
                </div>
            </article>
        @endforeach
    </div>

    {{-- In-flow detail panel (mobile-safe below 900px, avoids floating overlay traps) --}}
    @if ($this->selectedProject)
        @php $project = $this->selectedProject; @endphp
        <section class="detail-panel" aria-live="polite">
            <div class="detail-head">
                <div>
                    <p class="eyebrow">{{ $project['typology'] ?? $this->formatCategory($project['category'] ?? '') }}</p>
                    <h3 class="detail-title">{{ $project['title'] ?? 'Project Details' }}</h3>
                </div>
                <button type="button" class="filter-btn" wire:click="clearSelection">Close</button>
            </div>
            <p class="detail-meta">
                {{ $project['location'] ?? '' }}@if (!empty($project['area'])) · {{ $project['area'] }}@endif @if (!empty($project['year'])) · {{ $project['year'] }}@endif
            </p>
            <p class="detail-note">
                {{ $project['badge'] ?? 'Verified canonical project record from marketing/data/projects.json' }}
            </p>
        </section>
    @endif
</div>
