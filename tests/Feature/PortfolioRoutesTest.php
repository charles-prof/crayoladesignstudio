<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioRoutesTest extends TestCase
{
    public function test_primary_portfolio_pages_render_with_canonical_data(): void
    {
        $this->get('/')->assertOk()->assertSee('CRAYOLA DESIGN STUDIO');
        $this->get('/portfolio')->assertOk()->assertSee('Selected');
        $this->get('/about')->assertOk()->assertSee('About the Studio');
        $this->get('/services')->assertOk()->assertSee('What We Do');
        $this->get('/contact')->assertOk()->assertSee('Project Consultation Brief');
    }

    public function test_legacy_redirects_point_to_portfolio(): void
    {
        $this->get('/work')->assertRedirect('/portfolio');
        $this->get('/projects')->assertRedirect('/portfolio');
    }

    public function test_project_detail_routes_and_unknown_slug_fallback(): void
    {
        $this->get('/project/anthem-villa')->assertOk()->assertSee('Anthem');
        $this->get('/project/rudra')->assertOk()->assertSee('INTERACTIVE MASTERPLAN');
        $this->get('/project/commercial-office-workspace')->assertOk()->assertSee('ZONE WALKTHROUGH');
        $this->get('/project/does-not-exist')->assertRedirect('/portfolio');
    }

    public function test_health_endpoint_returns_expected_metadata(): void
    {
        $this->get('/api/health')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'stage' => 'v4a-staging',
                'projects' => 11,
            ]);
    }

    public function test_seo_metadata_a11y_enhancements_and_staging_guard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('cds-enhancements.css', false)
            ->assertSee('Skip to main content', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('rel="ard"', false)
            ->assertSee('og:title', false)
            ->assertSee('inter-400.woff2', false)
            ->assertSee('hero-poster.webp', false)
            ->assertSee('aria-label="Footer Navigation"', false)
            ->assertSee('noindex, nofollow, noarchive, nosnippet', false)
            ->assertDontSee('application/ld+json', false);
    }

    public function test_project_lightbox_is_keyboard_and_dialog_accessible(): void
    {
        $this->get('/project/anthem-villa')
            ->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertSee('keydown.enter.prevent', false)
            ->assertSee('width="1600" height="900"', false);
    }

    public function test_dynamic_sitemap_includes_core_pages_and_projects(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('https://crayoladesignstudio.com/', false)
            ->assertSee('https://crayoladesignstudio.com/portfolio', false)
            ->assertSee('https://crayoladesignstudio.com/project/anthem-villa', false)
            ->assertSee('https://crayoladesignstudio.com/project/rudra', false);
    }
}
