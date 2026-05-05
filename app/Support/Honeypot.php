<?php

namespace App\Support;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class Honeypot
{
    public static function triggered(Request $request): bool
    {
        return filled($request->input('website_url'));
    }

    public static function redirect(): RedirectResponse
    {
        return redirect()->route('thank-you')->with('status', 'Thanks. Your request has been received.');
    }
}
