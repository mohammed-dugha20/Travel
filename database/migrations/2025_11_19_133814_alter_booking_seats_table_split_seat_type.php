<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('booking_seats', function (Blueprint $table) {
            // Rename seat_type to passenger_type
            $table->renameColumn('seat_type', 'passenger_type');
        });

        Schema::table('booking_seats', function (Blueprint $table) {
            // Add new seat_quality column
            $table->string('seat_quality')
                ->after('passenger_type')
                ->default('standard')
                ->comment('e.g., standard, premium, vip');
                
            // Update comment on passenger_type
            DB::statement("ALTER TABLE booking_seats MODIFY passenger_type VARCHAR(255) COMMENT 'e.g., adult, child, infant, senior'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_seats', function (Blueprint $table) {
            // Remove seat_quality column
            $table->dropColumn('seat_quality');
        });

        Schema::table('booking_seats', function (Blueprint $table) {
            // Rename passenger_type back to seat_type
            $table->renameColumn('passenger_type', 'seat_type');
        });
    }
};
