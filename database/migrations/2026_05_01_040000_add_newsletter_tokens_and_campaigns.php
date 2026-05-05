<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newsletter_subscriptions', function (Blueprint $table): void {
            $table->string('unsubscribe_token')->nullable()->unique()->after('status');
        });

        DB::table('newsletter_subscriptions')
            ->whereNull('unsubscribe_token')
            ->orderBy('id')
            ->eachById(function (object $subscription): void {
                DB::table('newsletter_subscriptions')
                    ->where('id', $subscription->id)
                    ->update(['unsubscribe_token' => Str::random(48)]);
            });

        Schema::create('newsletter_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('subject');
            $table->text('preview_text')->nullable();
            $table->longText('body');
            $table->string('cta_label')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('segment_source')->nullable()->index();
            $table->string('status')->default('draft')->index();
            $table->unsignedInteger('recipient_count')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('newsletter_campaign_sends', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('newsletter_campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('newsletter_subscription_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->unique(['newsletter_campaign_id', 'newsletter_subscription_id'], 'newsletter_campaign_subscription_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_campaign_sends');
        Schema::dropIfExists('newsletter_campaigns');

        Schema::table('newsletter_subscriptions', function (Blueprint $table): void {
            $table->dropUnique(['unsubscribe_token']);
            $table->dropColumn('unsubscribe_token');
        });
    }
};
