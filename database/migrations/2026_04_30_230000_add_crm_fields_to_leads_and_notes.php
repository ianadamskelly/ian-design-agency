<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('priority')->default('normal')->after('assigned_to')->index();
            $table->string('follow_up_channel')->nullable()->after('follow_up_at');
            $table->text('follow_up_reason')->nullable()->after('follow_up_channel');
            $table->timestamp('follow_up_completed_at')->nullable()->after('follow_up_reason');
            $table->timestamp('last_contacted_at')->nullable()->after('follow_up_completed_at');
        });

        Schema::table('lead_notes', function (Blueprint $table) {
            $table->string('type')->default('note')->after('user_id')->index();
            $table->string('outcome')->nullable()->after('note');
            $table->timestamp('remind_at')->nullable()->after('outcome')->index();
        });
    }

    public function down(): void
    {
        Schema::table('lead_notes', function (Blueprint $table) {
            $table->dropColumn(['type', 'outcome', 'remind_at']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn([
                'priority',
                'follow_up_channel',
                'follow_up_reason',
                'follow_up_completed_at',
                'last_contacted_at',
            ]);
        });
    }
};
