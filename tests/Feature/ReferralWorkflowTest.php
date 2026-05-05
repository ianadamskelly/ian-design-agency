<?php

namespace Tests\Feature;

use App\Actions\CreateOrderAction;
use App\Actions\MarkOrderAsPaidAction;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ReferralProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReferralWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_referral_link_is_stored_and_attributed_to_contact_lead(): void
    {
        $profile = $this->referralProfile('referrer@example.test', 'IDA123');

        $this->get(route('referrals.track', $profile->code))
            ->assertRedirect(route('home'));

        $this->post(route('contact.store'), [
            'name' => 'Referred Lead',
            'email' => 'lead@example.test',
            'phone' => '123456',
            'message' => 'I need help with branding.',
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas('leads', [
            'email' => 'lead@example.test',
            'referral_profile_id' => $profile->id,
        ]);

        $this->assertDatabaseHas('referral_events', [
            'referral_profile_id' => $profile->id,
            'event_type' => 'lead_created',
        ]);
    }

    public function test_paid_referred_order_creates_rewards_for_referrer_and_referred_customer(): void
    {
        Mail::fake();

        $profile = $this->referralProfile('referrer@example.test', 'IDA123');
        $product = Product::create([
            'title' => 'Referral Product',
            'slug' => 'referral-product',
            'short_description' => 'Referral product.',
            'price' => 20,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->withSession(['referral_code' => $profile->code])
            ->post(route('checkout.store', $product), [
                'name' => 'Referred Buyer',
                'email' => 'buyer@example.test',
                'phone' => '123456',
                'payment_method' => 'manual',
            ])
            ->assertRedirect();

        $order = Order::where('order_number', 'like', 'IDA-%')->firstOrFail();

        $this->assertSame($profile->id, $order->referral_profile_id);

        app(MarkOrderAsPaidAction::class)->execute($order);

        $this->assertDatabaseHas('referral_events', [
            'referral_profile_id' => $profile->id,
            'order_id' => $order->id,
            'event_type' => 'order_paid',
        ]);

        $this->assertDatabaseHas('referral_rewards', [
            'referral_profile_id' => $profile->id,
            'source_order_id' => $order->id,
            'beneficiary_type' => 'referrer',
            'discount_percent' => 10,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('referral_rewards', [
            'referral_profile_id' => $profile->id,
            'source_order_id' => $order->id,
            'beneficiary_type' => 'referred',
            'discount_percent' => 10,
            'status' => 'pending',
        ]);
    }

    public function test_self_referral_does_not_attach_order_or_create_rewards(): void
    {
        Mail::fake();

        $profile = $this->referralProfile('self@example.test', 'SELF123');
        $product = Product::create([
            'title' => 'Self Referral Product',
            'slug' => 'self-referral-product',
            'short_description' => 'Self referral product.',
            'price' => 20,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $order = app(CreateOrderAction::class)->execute($product, [
            'name' => 'Self Buyer',
            'email' => 'self@example.test',
            'phone' => '123456',
            'payment_method' => 'manual',
            'referral_profile' => $profile,
        ]);

        $this->assertNull($order->referral_profile_id);

        app(MarkOrderAsPaidAction::class)->execute($order);

        $this->assertDatabaseCount('referral_rewards', 0);
    }

    public function test_portal_creates_and_displays_referral_profile(): void
    {
        [$user] = $this->portalCustomer('portal-referrer@example.test');

        $response = $this->actingAs($user)->get(route('portal.dashboard'));

        $profile = ReferralProfile::firstOrFail();

        $response
            ->assertOk()
            ->assertSee($profile->code)
            ->assertSee(route('referrals.track', $profile->code));
    }

    private function referralProfile(string $email, string $code): ReferralProfile
    {
        [, $customer] = $this->portalCustomer($email);

        return ReferralProfile::create([
            'customer_id' => $customer->id,
            'code' => $code,
            'status' => 'active',
            'reward_percent' => 10,
        ]);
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
