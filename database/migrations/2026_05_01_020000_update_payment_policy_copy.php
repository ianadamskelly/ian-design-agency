<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')
            ->where('slug', 'terms')
            ->update([
                'body' => '<p>By using this website, submitting a form, requesting a resource, or placing an order, you agree to use the site lawfully and provide accurate information.</p><p>Service scope, timelines, pricing, and deliverables are confirmed directly before paid work begins. Digital products are delivered after payment is confirmed through the available checkout or manual proof review process.</p>',
                'updated_at' => now(),
            ]);

        DB::table('pages')
            ->where('slug', 'refund-policy')
            ->update([
                'body' => '<p>Digital product download links are activated after payment confirmation. Because digital files can be accessed immediately after delivery, refunds are reviewed case by case.</p><p>If there is an issue with a file, payment confirmation, or delivery link, contact support with your order number so the issue can be corrected.</p>',
                'updated_at' => now(),
            ]);
    }
};
