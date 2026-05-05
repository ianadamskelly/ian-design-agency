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
        Schema::create('free_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('resource_type')->default('guide')->index();
            $table->string('file_path')->nullable();
            $table->string('preview_image')->nullable();
            $table->foreignId('related_service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('related_package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->boolean('is_published')->default(false)->index();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('free_resources');
    }
};
