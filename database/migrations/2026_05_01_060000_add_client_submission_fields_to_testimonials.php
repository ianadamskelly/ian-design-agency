<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('image')->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->after('case_study_id')->constrained()->nullOnDelete();
            $table->foreignId('project_id')->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->string('source_type')->default('admin')->after('project_id')->index();
            $table->string('status')->default('visible')->after('source_type')->index();
            $table->text('moderation_notes')->nullable()->after('status');
            $table->timestamp('submitted_at')->nullable()->after('moderation_notes');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropConstrainedForeignId('product_id');
            $table->dropConstrainedForeignId('project_id');
            $table->dropColumn([
                'source_type',
                'status',
                'moderation_notes',
                'submitted_at',
            ]);
        });
    }
};
