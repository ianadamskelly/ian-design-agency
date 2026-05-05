<?php

namespace Tests\Feature;

use App\Mail\DueFollowUpDigest;
use App\Models\CallBooking;
use App\Models\Lead;
use App\Models\Order;
use App\Models\Post;
use App\Models\Project;
use App\Models\Product;
use App\Models\User;
use App\Filament\Resources\CallBookings\CallBookingResource;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Projects\ProjectResource;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminCrmWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_user_management_and_editor_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk();

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_roles_have_resource_level_permissions(): void
    {
        $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
        $sales = User::factory()->create(['role' => 'sales', 'is_active' => true]);

        $this->assertTrue(Gate::forUser($editor)->allows('create', Post::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', Lead::class));

        $this->assertTrue(Gate::forUser($sales)->allows('create', Lead::class));
        $this->assertFalse(Gate::forUser($sales)->allows('create', Post::class));
    }

    public function test_login_event_updates_last_login_at(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true, 'last_login_at' => null]);

        Event::dispatch(new Login('web', $user, false));

        $this->assertNotNull($user->refresh()->last_login_at);
    }

    public function test_order_status_changes_are_audited(): void
    {
        $order = Order::create([
            'order_number' => 'IDA-TEST-ORDER',
            'subtotal' => 10,
            'discount_total' => 0,
            'total' => 10,
            'currency' => 'USD',
            'payment_status' => 'pending',
            'fulfillment_status' => 'pending',
        ]);

        $order->update(['payment_status' => 'paid']);

        $this->assertDatabaseHas('order_activities', [
            'order_id' => $order->id,
            'field' => 'payment_status',
            'old_value' => 'pending',
            'new_value' => 'paid',
        ]);
    }

    public function test_due_follow_up_command_queues_digest_and_marks_sent(): void
    {
        Mail::fake();

        $owner = User::factory()->create(['email' => 'sales@example.test', 'role' => 'sales', 'is_active' => true]);

        $lead = Lead::create([
            'name' => 'Due Lead',
            'email' => 'due@example.test',
            'phone' => '123456',
            'source' => 'contact',
            'status' => 'follow_up_later',
            'assigned_to' => $owner->id,
            'follow_up_at' => now()->subHour(),
            'follow_up_channel' => 'whatsapp',
            'follow_up_reason' => 'Check project readiness.',
        ]);

        $this->artisan('crm:send-follow-up-reminders')
            ->expectsOutput('Queued 1 follow-up reminder(s).')
            ->assertExitCode(0);

        Mail::assertQueued(DueFollowUpDigest::class, function (DueFollowUpDigest $mail) use ($lead): bool {
            return $mail->leads->contains('id', $lead->id);
        });

        $this->assertNotNull($lead->refresh()->follow_up_reminder_sent_at);
    }

    public function test_admin_navigation_badges_surface_urgent_work(): void
    {
        Lead::create([
            'name' => 'Overdue Lead',
            'email' => 'overdue@example.test',
            'phone' => '123456',
            'source' => 'contact',
            'status' => 'follow_up_later',
            'follow_up_at' => now()->subHour(),
        ]);

        CallBooking::create([
            'scheduled_at' => now()->setTime(12, 0),
            'duration_minutes' => 30,
            'timezone' => config('app.timezone'),
            'status' => 'scheduled',
        ]);

        Project::create([
            'title' => 'Late Website',
            'status' => 'in_progress',
            'due_at' => now()->subDay(),
        ]);

        Order::create([
            'order_number' => 'IDA-VERIFY-ME',
            'subtotal' => 10,
            'discount_total' => 0,
            'total' => 10,
            'currency' => 'USD',
            'payment_method' => 'sifalopay',
            'payment_status' => 'pending',
            'fulfillment_status' => 'pending',
            'sifalopay_key' => 'key',
        ]);

        $this->assertSame('1', LeadResource::getNavigationBadge());
        $this->assertSame('1', CallBookingResource::getNavigationBadge());
        $this->assertSame('1', ProjectResource::getNavigationBadge());
        $this->assertSame('1', OrderResource::getNavigationBadge());
    }
}
