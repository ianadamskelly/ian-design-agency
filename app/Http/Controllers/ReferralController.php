<?php

namespace App\Http\Controllers;

use App\Support\ReferralTracker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function show(Request $request, string $code, ReferralTracker $referrals): RedirectResponse
    {
        $profile = $referrals->remember($request, $code);

        return redirect()
            ->route('home')
            ->with('status', $profile ? 'Referral code applied.' : 'Referral code was not found.');
    }
}
