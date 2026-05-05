<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_header_groups_phase_two_navigation(): void
    {
        Setting::create([
            'key' => 'site.announcement',
            'value' => 'Member templates and AI tools are now available.',
            'group' => 'site',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Member templates and AI tools are now available.')
            ->assertSee('Resources')
            ->assertSee('Free Resources')
            ->assertSee('Templates')
            ->assertSee('Learn')
            ->assertSee('Courses')
            ->assertSee('AI Tools')
            ->assertSee('Login')
            ->assertSee('Book a Call');
    }

    public function test_top_bar_account_action_changes_for_portal_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('Log out')
            ->assertSee('Client Portal');
    }

    public function test_logged_in_user_sees_portal_action_away_from_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Portal')
            ->assertDontSee('Log out');
    }
}
