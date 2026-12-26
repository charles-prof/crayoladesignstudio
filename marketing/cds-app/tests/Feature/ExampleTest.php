<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Verify the v4a staging home page renders canonical JSON data with noindex.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Crayola Design Studio');
        $response->assertSee('noindex, nofollow, noarchive, nosnippet', false);
        $response->assertSee('Anthem Villa');
        $response->assertSee('Spatial UI Case Study');
    }

    /**
     * Verify the health endpoint reports canonical exported counts.
     */
    public function test_health_endpoint_reports_canonical_counts(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'stage' => 'v4a-staging',
                'projects' => 11,
            ]);
    }
}
