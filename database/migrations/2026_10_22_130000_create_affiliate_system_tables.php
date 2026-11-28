<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code')->unique()->nullable()->after('email');
            $table->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
            $table->decimal('affiliate_balance', 12, 4)->default(0.0000)->after('balance');
            $table->decimal('affiliate_commission_rate', 5, 2)->nullable()->after('affiliate_balance');
            $table->boolean('is_affiliate_active')->default(true)->after('affiliate_commission_rate');
        });

        Schema::create('affiliate_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('deposit_id')->nullable()->constrained('deposits')->nullOnDelete();
            $table->decimal('deposit_amount', 12, 4)->default(0.0000);
            $table->decimal('commission_rate', 5, 2)->default(5.00); // percentage e.g. 5.00%
            $table->decimal('commission_amount', 12, 4)->default(0.0000);
            $table->string('status')->default('approved'); // approved, pending, rejected
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['affiliate_id', 'status']);
            $table->index('referred_id');
        });

        Schema::create('affiliate_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 4);
            $table->string('type'); // transfer_to_balance, withdraw_bkash, withdraw_nagad, withdraw_rocket, withdraw_bank
            $table->text('account_info')->nullable();
            $table->string('status')->default('pending'); // pending, completed, rejected
            $table->string('transaction_reference')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_payouts');
        Schema::dropIfExists('affiliate_commissions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referred_by']);
            $table->dropColumn([
                'referral_code',
                'referred_by',
                'affiliate_balance',
                'affiliate_commission_rate',
                'is_affiliate_active',
            ]);
        });
    }
};
