<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resource_downloads', function (Blueprint $table) {
            $table->string('token')->nullable()->unique()->after('lead_id');
            $table->unsignedInteger('download_count')->default(0)->after('user_agent');
            $table->timestamp('downloaded_at')->nullable()->after('download_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_downloads', function (Blueprint $table) {
            $table->dropColumn([
                'token',
                'download_count',
                'downloaded_at',
            ]);
        });
    }
};
