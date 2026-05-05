<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'sifalopay_key') || ! Schema::hasColumn('orders', 'sifalopay_token')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY sifalopay_key TEXT NULL');
            DB::statement('ALTER TABLE orders MODIFY sifalopay_token LONGTEXT NULL');

            return;
        }

        Schema::table('orders', function ($table) {
            $table->text('sifalopay_key')->nullable()->change();
            $table->longText('sifalopay_token')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('orders', 'sifalopay_key') || ! Schema::hasColumn('orders', 'sifalopay_token')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY sifalopay_key VARCHAR(255) NULL');
            DB::statement('ALTER TABLE orders MODIFY sifalopay_token VARCHAR(255) NULL');

            return;
        }

        Schema::table('orders', function ($table) {
            $table->string('sifalopay_key')->nullable()->change();
            $table->string('sifalopay_token')->nullable()->change();
        });
    }
};
