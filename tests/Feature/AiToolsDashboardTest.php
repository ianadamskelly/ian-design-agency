<?php

namespace Tests\Feature;

use App\Models\AiTool;
use App\Models\Customer;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AiToolsDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_tools_show_in_portal_dashboard(): void
    {
        [$user] = $this->portalCustomer('ai@example.test');
        $tool = $this->tool();

        $this->actingAs($user)
            ->get(route('ai-tools.index'))
            ->assertOk()
            ->assertSee($tool->name);
    }

    public function test_customer_can_run_tool_and_save_output(): void
    {
        [$user, $customer] = $this->portalCustomer('runner@example.test');
        $tool = $this->tool();

        $this->actingAs($user)
            ->post(route('ai-tools.run', $tool), [
                'business_name' => 'Bright School',
                'audience' => 'parents choosing a school',
                'offer' => 'admissions campaign templates',
                'goal' => 'increase qualified enquiries',
                'tone' => 'clear and reassuring',
            ])
            ->assertRedirect(route('ai-tools.show', $tool));

        $this->assertDatabaseHas('ai_tool_runs', [
            'ai_tool_id' => $tool->id,
            'customer_id' => $customer->id,
            'provider' => 'local',
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->get(route('ai-tools.show', $tool))
            ->assertOk()
            ->assertSee('Brand brief draft')
            ->assertSee('Bright School');
    }

    public function test_member_only_tool_requires_active_membership(): void
    {
        [$user, $customer] = $this->portalCustomer('member-ai@example.test');
        $tool = $this->tool(['requires_membership' => true]);

        $this->actingAs($user)
            ->get(route('ai-tools.show', $tool))
            ->assertForbidden();

        $plan = MembershipPlan::create([
            'name' => 'AI Membership',
            'slug' => 'ai-membership',
            'is_active' => true,
        ]);

        Membership::create([
            'customer_id' => $customer->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
        ]);

        $this->actingAs($user)
            ->get(route('ai-tools.show', $tool))
            ->assertOk();
    }

    public function test_daily_limit_is_enforced(): void
    {
        [$user] = $this->portalCustomer('limit-ai@example.test');
        $tool = $this->tool(['daily_limit' => 1]);

        $payload = [
            'business_name' => 'Limit Studio',
            'audience' => 'small businesses',
            'offer' => 'brand templates',
            'goal' => 'save time',
            'tone' => 'practical',
        ];

        $this->actingAs($user)->post(route('ai-tools.run', $tool), $payload)->assertRedirect();
        $this->actingAs($user)->post(route('ai-tools.run', $tool), $payload)->assertRedirect();

        $this->assertDatabaseCount('ai_tool_runs', 1);
    }

    private function tool(array $attributes = []): AiTool
    {
        return AiTool::create(array_merge([
            'name' => 'Brand Brief Generator',
            'slug' => 'brand-brief-generator',
            'description' => 'Draft a brand brief.',
            'tool_type' => 'brand_brief',
            'daily_limit' => 5,
            'requires_membership' => false,
            'is_active' => true,
        ], $attributes));
    }

    private function portalCustomer(string $email): array
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => 'customer',
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $email,
        ]);

        return [$user, $customer];
    }
}
