<?php

namespace Tests\Feature;

use App\Mail\AdminLeadReceived;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_creates_lead_and_notifies_admin(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Lead Person',
            'email' => 'lead@example.test',
            'phone' => '123456',
            'organization_name' => 'Lead Studio',
            'service_interest' => 'Brand Identity System',
            'message' => 'We need help with our brand.',
        ])->assertRedirect(route('thank-you'));

        $this->assertDatabaseHas(Lead::class, [
            'email' => 'lead@example.test',
            'source' => 'contact',
            'status' => 'new',
        ]);

        Mail::assertQueued(AdminLeadReceived::class, function (AdminLeadReceived $mail): bool {
            return $mail->lead->email === 'lead@example.test'
                && $mail->formName === 'contact';
        });
    }
}
