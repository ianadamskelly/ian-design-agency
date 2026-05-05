<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEmptyStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_indexes_show_honest_empty_states_without_fallback_records(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('No published services are available yet')
            ->assertDontSee('Brand Identity System');

        $this->get('/packages')
            ->assertOk()
            ->assertSee('No published packages are available yet')
            ->assertDontSee('Website Launch Kit');

        $this->get('/resources')
            ->assertOk()
            ->assertSee('No published free resources are available yet')
            ->assertDontSee('School Admissions Campaign Checklist');

        $this->get('/shop')
            ->assertOk()
            ->assertSee('No published digital products are available yet')
            ->assertDontSee('School Admissions Campaign Canva Kit');

        $this->get('/blog')
            ->assertOk()
            ->assertSee('No published articles are available yet')
            ->assertDontSee('How Schools Can Increase Admission Enquiries');
    }

    public function test_homepage_does_not_render_fake_proof_or_articles_without_published_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('School Campaign Visual System')
            ->assertDontSee('Small Business Launch Identity')
            ->assertDontSee('How Schools Can Increase Admission Enquiries');
    }
}
