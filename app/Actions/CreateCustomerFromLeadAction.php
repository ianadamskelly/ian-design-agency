<?php

namespace App\Actions;

use App\Models\Customer;
use App\Models\Lead;

class CreateCustomerFromLeadAction
{
    public function execute(Lead $lead): ?Customer
    {
        if (! $lead->email) {
            return null;
        }

        $customer = Customer::updateOrCreate(
            ['email' => $lead->email],
            [
                'name' => $lead->name,
                'phone' => $lead->phone,
                'organization_name' => $lead->organization_name,
            ],
        );

        $lead->update([
            'status' => 'won',
            'converted_at' => $lead->converted_at ?: now(),
        ]);

        return $customer;
    }
}
