<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_proof_path')->nullable()->after('notes');
            $table->string('payment_proof_original_name')->nullable()->after('payment_proof_path');
            $table->string('payment_reference')->nullable()->after('payment_proof_original_name');
            $table->timestamp('payment_submitted_at')->nullable()->after('payment_reference');
            $table->text('sifalopay_key')->nullable()->after('payment_submitted_at');
            $table->longText('sifalopay_token')->nullable()->after('sifalopay_key');
            $table->string('sifalopay_sid')->nullable()->index()->after('sifalopay_token');
            $table->string('sifalopay_status')->nullable()->index()->after('sifalopay_sid');
            $table->json('sifalopay_response')->nullable()->after('sifalopay_status');
            $table->timestamp('sifalopay_verified_at')->nullable()->after('sifalopay_response');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_proof_path',
                'payment_proof_original_name',
                'payment_reference',
                'payment_submitted_at',
                'sifalopay_key',
                'sifalopay_token',
                'sifalopay_sid',
                'sifalopay_status',
                'sifalopay_response',
                'sifalopay_verified_at',
            ]);
        });
    }
};
