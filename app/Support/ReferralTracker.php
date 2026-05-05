<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\Order;
use App\Models\ReferralProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReferralTracker
{
    public const SESSION_KEY = 'referral_code';

    public function remember(Request $request, string $code): ?ReferralProfile
    {
        $profile = ReferralProfile::query()
            ->active()
            ->where('code', Str::upper($code))
            ->first();

        if ($profile) {
            $request->session()->put(self::SESSION_KEY, $profile->code);
        }

        return $profile;
    }

    public function current(Request $request): ?ReferralProfile
    {
        $code = $request->input('referral_code') ?: $request->session()->get(self::SESSION_KEY);

        if (! filled($code)) {
            return null;
        }

        return ReferralProfile::query()
            ->active()
            ->where('code', Str::upper($code))
            ->first();
    }

    public function profileFor(Customer $customer): ReferralProfile
    {
        return $customer->referralProfile()->firstOrCreate([], [
            'code' => $this->uniqueCode($customer),
            'status' => 'active',
            'reward_percent' => 10,
        ]);
    }

    public function recordPaidOrder(Order $order): void
    {
        $order->loadMissing(['customer', 'referralProfile.customer']);

        $profile = $order->referralProfile;

        if (! $profile || ! $order->customer || $profile->customer_id === $order->customer_id) {
            return;
        }

        $profile->events()->firstOrCreate([
            'order_id' => $order->id,
            'event_type' => 'order_paid',
        ], [
            'lead_id' => $order->lead_id,
            'referred_customer_id' => $order->customer_id,
        ]);

        $profile->rewards()->firstOrCreate([
            'source_order_id' => $order->id,
            'beneficiary_type' => 'referrer',
        ], [
            'beneficiary_customer_id' => $profile->customer_id,
            'discount_percent' => $profile->reward_percent,
            'status' => 'pending',
        ]);

        $profile->rewards()->firstOrCreate([
            'source_order_id' => $order->id,
            'beneficiary_type' => 'referred',
        ], [
            'beneficiary_customer_id' => $order->customer_id,
            'discount_percent' => $profile->reward_percent,
            'status' => 'pending',
        ]);
    }

    private function uniqueCode(Customer $customer): string
    {
        $base = Str::upper(Str::slug(Str::before($customer->name, ' '), ''));
        $base = $base ?: 'IDA';

        do {
            $code = $base.Str::upper(Str::random(5));
        } while (ReferralProfile::where('code', $code)->exists());

        return $code;
    }
}
