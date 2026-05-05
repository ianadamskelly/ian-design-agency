<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_tools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('tool_type')->default('brand_brief')->index();
            $table->longText('prompt_template')->nullable();
            $table->json('input_schema')->nullable();
            $table->unsignedInteger('daily_limit')->default(5);
            $table->boolean('requires_membership')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('ai_tool_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_tool_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->json('inputs')->nullable();
            $table->longText('output')->nullable();
            $table->string('status')->default('completed')->index();
            $table->string('provider')->default('local')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_tool_runs');
        Schema::dropIfExists('ai_tools');
    }
};
