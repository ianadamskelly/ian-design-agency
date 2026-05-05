<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\AiTool;
use App\Models\AiToolRun;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Download;
use App\Models\FreeResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\Project;
use App\Models\ResourceDownload;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('portal.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_register_and_get_linked_to_existing_customer_record(): void
    {
        $customer = Customer::create([
            'name' => 'Existing Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
        ]);

        $this->post(route('portal.register.store'), [
            'name' => 'Existing Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'organization_name' => 'Buyer Studio',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ])->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticated();

        $customer->refresh();

        $this->assertNotNull($customer->user_id);
        $this->assertDatabaseHas('users', [
            'email' => 'buyer@example.test',
            'role' => 'customer',
            'is_active' => true,
        ]);
    }

    public function test_customer_dashboard_only_shows_linked_customer_records(): void
    {
        [$user, $customer] = $this->portalCustomer('portal@example.test');
        [, $otherCustomer] = $this->portalCustomer('other@example.test');

        $product = Product::create([
            'title' => 'Portal Template',
            'slug' => 'portal-template',
            'short_description' => 'Template.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $file = $product->files()->create([
            'file_name' => 'portal-template.zip',
            'file_path' => 'products/files/portal-template.zip',
        ]);

        $order = Order::create([
            'order_number' => 'IDA-PORTAL-001',
            'customer_id' => $customer->id,
            'subtotal' => 10,
            'total' => 10,
            'currency' => 'USD',
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
            'paid_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'title' => 'Portal Template',
            'quantity' => 1,
            'unit_price' => 10,
            'total' => 10,
        ]);

        Download::create([
            'order_id' => $order->id,
            'product_file_id' => $file->id,
            'customer_id' => $customer->id,
            'token' => Str::random(64),
            'expires_at' => now()->addDays(14),
        ]);

        Project::create([
            'customer_id' => $customer->id,
            'title' => 'Visible Website Project',
            'status' => 'in_progress',
        ]);

        Order::create([
            'order_number' => 'IDA-OTHER-001',
            'customer_id' => $otherCustomer->id,
            'subtotal' => 20,
            'total' => 20,
            'currency' => 'USD',
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
        ]);

        Project::create([
            'customer_id' => $otherCustomer->id,
            'title' => 'Hidden Project',
            'status' => 'in_progress',
        ]);

        $this->actingAs($user)
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('IDA-PORTAL-001')
            ->assertSee('Portal Template')
            ->assertSee('Visible Website Project')
            ->assertDontSee('IDA-OTHER-001')
            ->assertDontSee('Hidden Project');
    }

    public function test_customer_dashboard_surfaces_recent_activity_and_free_resources(): void
    {
        [$user, $customer] = $this->portalCustomer('activity@example.test');

        $product = Product::create([
            'title' => 'Activity Template',
            'slug' => 'activity-template',
            'short_description' => 'Template.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $file = $product->files()->create([
            'file_name' => 'activity-template.zip',
            'file_path' => 'products/files/activity-template.zip',
        ]);

        $order = Order::create([
            'order_number' => 'IDA-ACTIVITY-001',
            'customer_id' => $customer->id,
            'subtotal' => 10,
            'total' => 10,
            'currency' => 'USD',
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
            'paid_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'title' => 'Activity Template',
            'quantity' => 1,
            'unit_price' => 10,
            'total' => 10,
        ]);

        Download::create([
            'order_id' => $order->id,
            'product_file_id' => $file->id,
            'customer_id' => $customer->id,
            'token' => Str::random(64),
            'download_count' => 1,
            'last_downloaded_at' => now(),
            'expires_at' => now()->addDays(14),
        ]);

        Project::create([
            'customer_id' => $customer->id,
            'title' => 'Activity Website Project',
            'status' => 'in_progress',
        ]);

        $resource = FreeResource::create([
            'title' => 'Activity Brand Checklist',
            'slug' => 'activity-brand-checklist',
            'description' => 'Checklist.',
            'resource_type' => 'checklist',
            'file_path' => 'free-resources/activity-brand-checklist.pdf',
            'is_published' => true,
        ]);

        ResourceDownload::create([
            'free_resource_id' => $resource->id,
            'token' => 'activity-resource-token',
            'name' => $customer->name,
            'email' => $customer->email,
            'download_count' => 1,
            'downloaded_at' => now(),
        ]);

        $course = Course::create([
            'title' => 'Activity Course',
            'slug' => 'activity-course',
            'short_description' => 'Course.',
            'access_type' => 'public',
            'is_published' => true,
        ]);

        CourseEnrollment::create([
            'course_id' => $course->id,
            'customer_id' => $customer->id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        $tool = AiTool::create([
            'name' => 'Activity AI Tool',
            'slug' => 'activity-ai-tool',
            'description' => 'Tool.',
            'tool_type' => 'brand_brief',
            'input_schema' => [],
            'daily_limit' => 5,
            'is_active' => true,
        ]);

        AiToolRun::create([
            'ai_tool_id' => $tool->id,
            'customer_id' => $customer->id,
            'inputs' => ['business_name' => 'Activity'],
            'output' => 'Activity output',
            'status' => 'completed',
            'provider' => 'local',
        ]);

        $this->actingAs($user)
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertSee('Recent activity')
            ->assertSee('IDA-ACTIVITY-001')
            ->assertSee('Activity Template')
            ->assertSee('Activity Website Project')
            ->assertSee('Free resources')
            ->assertSee('Activity Brand Checklist')
            ->assertSee('Activity Course')
            ->assertSee('Activity AI Tool')
            ->assertSee('Downloaded free resource');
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
