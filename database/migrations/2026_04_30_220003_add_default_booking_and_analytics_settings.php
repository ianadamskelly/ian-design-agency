<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach ([
            ['key' => 'analytics.ga4_measurement_id', 'value' => '', 'group' => 'analytics'],
            ['key' => 'analytics.meta_pixel_id', 'value' => '', 'group' => 'analytics'],
            ['key' => 'site.phone', 'value' => '', 'group' => 'site'],
            ['key' => 'site.service_area', 'value' => 'Serving schools, small businesses, and organizations across Kenya and beyond.', 'group' => 'site'],
        ] as $setting) {
            if (DB::table('settings')->where('key', $setting['key'])->exists()) {
                continue;
            }

            DB::table('settings')->insert([
                ...$setting,
                'type' => 'string',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([
            ['weekday' => 2, 'starts_at' => '10:00', 'ends_at' => '13:00', 'label' => 'Tuesday strategy calls'],
            ['weekday' => 4, 'starts_at' => '14:00', 'ends_at' => '17:00', 'label' => 'Thursday strategy calls'],
        ] as $availability) {
            $exists = DB::table('call_availabilities')
                ->where('weekday', $availability['weekday'])
                ->where('starts_at', $availability['starts_at'])
                ->where('ends_at', $availability['ends_at'])
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('call_availabilities')->insert([
                ...$availability,
                'slot_minutes' => 30,
                'buffer_minutes' => 15,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('settings')
            ->whereIn('key', [
                'analytics.ga4_measurement_id',
                'analytics.meta_pixel_id',
                'site.phone',
                'site.service_area',
            ])
            ->where('value', '')
            ->delete();

        DB::table('call_availabilities')
            ->whereIn('label', ['Tuesday strategy calls', 'Thursday strategy calls'])
            ->delete();
    }
};
