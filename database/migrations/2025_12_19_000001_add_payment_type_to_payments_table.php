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
        Schema::table('payments', function (Blueprint $table) {
            // Add payment type to categorize the three types of invoices
            $table->enum('payment_type', [
                'booking_office_profit',
                'platform_admin_profit',
                'service_office_profit'
            ])->after('booking_id')->comment('Type of payment invoice');

            // Add recipient office (nullable for platform admin payments)
            $table->foreignId('recipient_office_id')
                ->nullable()
                ->after('payment_type')
                ->constrained('offices')
                ->onDelete('cascade')
                ->comment('Office that receives this payment');

            // Replace is_verified with is_paid for payment status
            $table->boolean('is_paid')->default(false)->after('is_verified')->comment('Payment status');
            $table->dateTime('paid_at')->nullable()->after('is_paid')->comment('When payment was marked as paid');

            // Add notes field for additional information
            $table->text('notes')->nullable()->after('paid_at');

            // Drop the old is_verified column
            $table->dropColumn('is_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Restore is_verified
            $table->boolean('is_verified')->default(false)->after('transaction_id');

            // Drop new columns
            $table->dropForeign(['recipient_office_id']);
            $table->dropColumn([
                'payment_type',
                'recipient_office_id',
                'is_paid',
                'paid_at',
                'notes'
            ]);
        });
    }
};
