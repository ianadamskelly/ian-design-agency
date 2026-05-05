<?php

namespace Tests\Feature;

use App\Actions\CreateProjectFromLeadAction;
use App\Models\Customer;
use App\Models\Lead;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateProjectFromLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_customer_and_project_from_a_won_lead(): void
    {
        $lead = Lead::create([
            'name' => 'Jane Founder',
            'email' => 'jane@example.test',
            'phone' => '123456789',
            'organization_name' => 'Jane Studio',
            'service_interest' => 'Website Launch Kit',
            'budget_range' => '1500_5000',
            'message' => 'We need a launch website.',
            'source' => 'book_call',
            'status' => 'qualified',
        ]);

        $project = app(CreateProjectFromLeadAction::class)->execute($lead);

        $this->assertDatabaseHas(Customer::class, [
            'email' => 'jane@example.test',
            'organization_name' => 'Jane Studio',
        ]);

        $this->assertDatabaseHas(Project::class, [
            'lead_id' => $lead->id,
            'customer_id' => $project->customer_id,
            'title' => 'Website Launch Kit for Jane Founder',
            'status' => 'planned',
        ]);

        $lead->refresh();

        $this->assertSame('won', $lead->status);
        $this->assertNotNull($lead->converted_at);
    }
}
