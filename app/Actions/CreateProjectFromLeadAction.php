<?php

namespace App\Actions;

use App\Models\Lead;
use App\Models\Project;

class CreateProjectFromLeadAction
{
    public function execute(Lead $lead): Project
    {
        $customer = app(CreateCustomerFromLeadAction::class)->execute($lead);

        $project = Project::firstOrCreate(
            ['lead_id' => $lead->id],
            [
                'customer_id' => $customer?->id,
                'title' => $this->projectTitle($lead),
                'project_type' => $lead->service_interest,
                'status' => 'planned',
                'budget_range' => $lead->budget_range,
                'starts_at' => now()->toDateString(),
                'notes' => $lead->message,
            ],
        );

        return $project->refresh()->load(['lead', 'customer']);
    }

    private function projectTitle(Lead $lead): string
    {
        $interest = $lead->service_interest ?: 'Project';

        return "{$interest} for {$lead->name}";
    }
}
