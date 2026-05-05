<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $existing = DB::table('settings')->where('key', 'site.email')->first();

        if (! $existing) {
            DB::table('settings')->insert([
                'key' => 'site.email',
                'value' => 'admin@kuzakizazi.com',
                'type' => 'string',
                'group' => 'site',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        if (in_array($existing->value, ['hello@example.com', ''], true)) {
            DB::table('settings')
                ->where('key', 'site.email')
                ->update([
                    'value' => 'admin@kuzakizazi.com',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        //
    }
};
