<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->after('notes')->comment('Payment transaction reference ID');
            $table->string('payment_proof_path')->nullable()->after('transaction_id')->comment('Optional payment screenshot/proof');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_proof_path')->comment('When payment was verified by admin');
            $table->foreignId('payment_verified_by')->nullable()->after('payment_verified_at')->constrained('users')->onDelete('set null')->comment('Admin who verified the payment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['payment_verified_by']);
            $table->dropColumn(['transaction_id', 'payment_proof_path', 'payment_verified_at', 'payment_verified_by']);
        });
    }
};
