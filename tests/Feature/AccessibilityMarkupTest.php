<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessibilityMarkupTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_includes_skip_link_and_main_landmark_target(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Skip to content')
            ->assertSee('id="main-content"', false);
    }

    public function test_form_validation_errors_are_exposed_to_assistive_technology(): void
    {
        $this->followingRedirects()
            ->from(route('contact.create'))
            ->post(route('contact.store'), [])
            ->assertOk()
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('id="name-error"', false);
    }
}
