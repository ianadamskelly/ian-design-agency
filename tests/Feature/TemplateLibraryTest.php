<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\Order;
use App\Models\Product;
use App\Models\TemplateCategory;
use App\Models\TemplateItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TemplateLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_template_can_be_browsed_and_downloaded(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('templates/files/public-template.zip', 'Public template');

        $template = $this->template([
            'title' => 'Public Campaign Template',
            'slug' => 'public-campaign-template',
            'access_type' => 'public',
            'file_path' => 'templates/files/public-template.zip',
        ]);

        $this->get(route('templates.index'))
            ->assertOk()
            ->assertSee('Public Campaign Template');

        $this->get(route('templates.download', $template))
            ->assertOk();

        $this->assertSame(1, $template->refresh()->download_count);
    }

    public function test_member_template_requires_active_membership(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('templates/files/member-template.zip', 'Member template');

        $template = $this->template([
            'title' => 'Member Brand Template',
            'slug' => 'member-brand-template',
            'access_type' => 'member',
            'file_path' => 'templates/files/member-template.zip',
        ]);

        $this->get(route('templates.download', $template))
            ->assertForbidden();

        [$user, $customer] = $this->portalCustomer('member@example.test');
        $plan = MembershipPlan::create([
            'name' => 'Template Membership',
            'slug' => 'template-membership',
            'is_active' => true,
        ]);

        Membership::create([
            'customer_id' => $customer->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
        ]);

        $this->actingAs($user)
            ->get(route('templates.download', $template))
            ->assertOk();
    }

    public function test_purchased_template_requires_paid_related_product_order(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('templates/files/purchased-template.zip', 'Purchased template');

        [$user, $customer] = $this->portalCustomer('buyer@example.test');

        $product = Product::create([
            'title' => 'Template Product',
            'slug' => 'template-product',
            'short_description' => 'Template product.',
            'price' => 25,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $template = $this->template([
            'title' => 'Purchased Launch Template',
            'slug' => 'purchased-launch-template',
            'access_type' => 'purchased',
            'related_product_id' => $product->id,
            'file_path' => 'templates/files/purchased-template.zip',
        ]);

        $this->actingAs($user)
            ->get(route('templates.download', $template))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('templates.show', $template))
            ->assertRedirect(route('checkout.show', $product));

        $order = Order::create([
            'order_number' => 'IDA-TEMPLATE-001',
            'customer_id' => $customer->id,
            'subtotal' => 25,
            'total' => 25,
            'currency' => 'USD',
            'payment_status' => 'paid',
            'fulfillment_status' => 'fulfilled',
            'paid_at' => now(),
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'title' => $product->title,
            'quantity' => 1,
            'unit_price' => 25,
            'total' => 25,
        ]);

        $this->actingAs($user)
            ->get(route('templates.download', $template))
            ->assertOk();
    }

    private function template(array $attributes = []): TemplateItem
    {
        $category = TemplateCategory::create([
            'name' => 'Campaigns',
            'slug' => 'campaigns',
            'is_active' => true,
        ]);

        return TemplateItem::create(array_merge([
            'template_category_id' => $category->id,
            'title' => 'Template',
            'slug' => 'template',
            'short_description' => 'A useful template.',
            'access_type' => 'public',
            'file_name' => 'template.zip',
            'is_published' => true,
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
