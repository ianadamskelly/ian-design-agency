<?php

namespace Tests\Feature;

use App\Models\CallBooking;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOperationalNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_contact_lead_creates_filament_database_notification(): void
    {
        Mail::fake();
        $admin = $this->adminUser();

        $this->post(route('contact.store'), [
            'name' => 'New Lead',
            'email' => 'lead@example.test',
            'phone' => '123456',
            'service_interest' => 'Website',
        ])->assertRedirect(route('thank-you'));

        $this->assertNotificationFor($admin, 'New lead received');
    }

    public function test_payment_proof_submission_notifies_admin(): void
    {
        Mail::fake();
        Storage::fake('public');
        $admin = $this->adminUser();
        $order = $this->pendingOrder();

        $this->post(route('checkout.payment-proof', $order), [
            'payment_reference' => 'MPESA123',
            'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
        ])->assertRedirect();

        $this->assertNotificationFor($admin, 'Manual payment proof submitted');
    }

    public function test_due_call_command_sends_filament_notification_once(): void
    {
        $admin = $this->adminUser();
        $lead = Lead::create([
            'name' => 'Call Lead',
            'email' => 'call@example.test',
            'phone' => '123456',
            'source' => 'book_call',
            'status' => 'new',
        ]);

        $booking = CallBooking::create([
            'lead_id' => $lead->id,
            'scheduled_at' => now()->addMinutes(30),
            'duration_minutes' => 30,
            'timezone' => config('app.timezone'),
            'status' => 'scheduled',
        ]);

        $this->artisan('crm:send-due-call-notifications')
            ->expectsOutput('Sent 1 due call notification(s).')
            ->assertExitCode(0);

        $this->assertNotificationFor($admin, 'Strategy call due soon');
        $this->assertNotNull($booking->refresh()->call_reminder_notified_at);

        $this->artisan('crm:send-due-call-notifications')
            ->expectsOutput('No due calls need notifications.')
            ->assertExitCode(0);
    }

    public function test_failed_sifalopay_verification_notifies_admin_once(): void
    {
        Mail::fake();
        $admin = $this->adminUser();

        config([
            'services.sifalopay.username' => 'user',
            'services.sifalopay.password' => 'secret',
        ]);

        $order = Order::create([
            'order_number' => 'IDA-FAILED-SIFALO',
            'subtotal' => 10,
            'discount_total' => 0,
            'total' => 10,
            'currency' => 'USD',
            'payment_method' => 'sifalopay',
            'payment_status' => 'pending',
            'fulfillment_status' => 'pending',
            'sifalopay_key' => 'key',
        ]);

        Http::fake([
            'api.sifalopay.com/gateway/verify.php' => Http::response([
                'sid' => 'FAILED123',
                'amount' => '10',
                'status' => 'failure',
                'code' => 600,
            ]),
        ]);

        $this->artisan('payments:verify-sifalopay')
            ->expectsOutput('Verified 1 Sifalopay order(s). Marked 0 paid.')
            ->assertExitCode(0);

        $this->assertNotificationFor($admin, 'Sifalopay verification needs attention');
        $this->assertNotNull($order->refresh()->sifalopay_failure_notified_at);

        $this->artisan('payments:verify-sifalopay')
            ->expectsOutput('Verified 1 Sifalopay order(s). Marked 0 paid.')
            ->assertExitCode(0);

        $this->assertSame(1, $admin->notifications()->where('data->title', 'Sifalopay verification needs attention')->count());
    }

    private function adminUser(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function pendingOrder(): Order
    {
        $product = Product::create([
            'title' => 'Template Pack',
            'slug' => 'template-pack',
            'short_description' => 'Useful templates.',
            'price' => 10,
            'currency' => 'USD',
            'is_published' => true,
        ]);

        $this->post(route('checkout.store', $product), [
            'name' => 'Template Buyer',
            'email' => 'buyer@example.test',
            'phone' => '123456',
            'payment_method' => 'manual',
        ]);

        return Order::firstOrFail();
    }

    private function assertNotificationFor(User $user, string $title): void
    {
        $this->assertTrue(
            $user->notifications()->where('data->title', $title)->exists(),
            "Expected database notification [{$title}] for {$user->email}.",
        );
    }
}
