<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('call_bookings', function (Blueprint $table): void {
            $table->timestamp('call_reminder_notified_at')->nullable()->after('cancelled_at');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->timestamp('sifalopay_failure_notified_at')->nullable()->after('sifalopay_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('call_bookings', function (Blueprint $table): void {
            $table->dropColumn('call_reminder_notified_at');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn('sifalopay_failure_notified_at');
        });
    }
};
