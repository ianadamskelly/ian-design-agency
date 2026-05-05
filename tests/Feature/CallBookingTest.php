<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Models\CallAvailability;
use App\Models\CallBooking;
use App\Models\Lead;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CallBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_requires_email_and_whatsapp(): void
    {
        $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'name' => 'No Contact Details',
            ])
            ->assertRedirect(route('contact.create'))
            ->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_book_call_creates_lead_and_scheduled_booking(): void
    {
        Mail::fake();

        $date = CarbonImmutable::now()->next(CarbonImmutable::TUESDAY);

        CallAvailability::create([
            'weekday' => $date->dayOfWeek,
            'starts_at' => '10:00',
            'ends_at' => '11:00',
            'slot_minutes' => 30,
            'buffer_minutes' => 0,
            'is_active' => true,
        ]);

        $slot = $date->setTime(10, 0)->format('Y-m-d H:i:s');

        $this->post(route('book-call.store'), [
            'name' => 'Call Lead',
            'email' => 'call@example.test',
            'phone' => '+254700000000',
            'organization_name' => 'Call Studio',
            'budget_range' => '500_1500',
            'timeline' => 'this_month',
            'scheduled_at' => $slot,
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas(Lead::class, [
            'email' => 'call@example.test',
            'source' => 'book_call',
        ]);

        $this->assertDatabaseHas(CallBooking::class, [
            'scheduled_at' => $slot,
            'status' => 'scheduled',
        ]);

        Mail::assertQueued(AdminLeadReceived::class);
    }
}
