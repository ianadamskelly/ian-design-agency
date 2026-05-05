<?php

namespace Tests\Feature;

use App\Actions\CreateCustomerFromLeadAction;
use App\Models\Customer;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateCustomerFromLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_customer_and_marks_lead_won(): void
    {
        $lead = Lead::create([
            'name' => 'Customer Lead',
            'email' => 'customer-lead@example.test',
            'phone' => '123456789',
            'organization_name' => 'Customer Studio',
            'source' => 'contact',
            'status' => 'proposal_sent',
        ]);

        $customer = app(CreateCustomerFromLeadAction::class)->execute($lead);

        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertDatabaseHas(Customer::class, [
            'email' => 'customer-lead@example.test',
            'organization_name' => 'Customer Studio',
        ]);

        $lead->refresh();

        $this->assertSame('won', $lead->status);
        $this->assertNotNull($lead->converted_at);
    }

    public function test_it_does_not_create_customer_without_email(): void
    {
        $lead = Lead::create([
            'name' => 'Phone Only Lead',
            'phone' => '123456789',
            'source' => 'contact',
            'status' => 'qualified',
        ]);

        $customer = app(CreateCustomerFromLeadAction::class)->execute($lead);

        $this->assertNull($customer);
        $this->assertDatabaseCount('customers', 0);
        $this->assertSame('qualified', $lead->refresh()->status);
    }
}
