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
        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marketer_id')->constrained()->restrictOnDelete();
            $table->foreignId('referred_user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('commission_mode', 20);
            $table->unsignedBigInteger('commission_amount_minor');
            $table->char('currency', 3);
            $table->unsignedSmallInteger('percentage_basis_points')->nullable();
            $table->unsignedBigInteger('fixed_amount_minor')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('paid_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->string('payout_reference', 120)->nullable();
            $table->text('payout_note')->nullable();
            $table->timestamps();

            $table->index(['marketer_id', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
    }
};
