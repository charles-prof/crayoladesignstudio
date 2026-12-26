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
}
