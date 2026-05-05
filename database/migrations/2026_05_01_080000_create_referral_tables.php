<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referral_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('status')->default('active')->index();
            $table->unsignedTinyInteger('reward_percent')->default(10);
            $table->timestamps();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('referred_by_referral_profile_id')->nullable()->after('user_id')->constrained('referral_profiles')->nullOnDelete();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('referral_profile_id')->nullable()->after('assigned_to')->constrained()->nullOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('referral_profile_id')->nullable()->after('lead_id')->constrained()->nullOnDelete();
        });

        Schema::create('referral_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referral_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('referred_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('event_type')->index();
            $table->timestamps();
        });

        Schema::create('referral_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referral_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('beneficiary_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('source_order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('beneficiary_type')->index();
            $table->unsignedTinyInteger('discount_percent')->default(10);
            $table->string('status')->default('pending')->index();
            $table->dateTime('redeemed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_rewards');
        Schema::dropIfExists('referral_events');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referral_profile_id');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referral_profile_id');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by_referral_profile_id');
        });

        Schema::dropIfExists('referral_profiles');
    }
};
