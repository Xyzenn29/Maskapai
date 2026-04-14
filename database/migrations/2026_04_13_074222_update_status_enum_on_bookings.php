<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // STEP 1: bersihkan data yang tidak valid
        DB::table('bookings')
            ->whereNotIn('status', ['pending', 'paid', 'confirmed', 'cancelled'])
            ->update(['status' => 'pending']);

        // STEP 2: ubah ENUM
        DB::statement("
            ALTER TABLE bookings 
            MODIFY status ENUM(
                'pending',
                'paid',
                'confirmed',
                'cancelled'
            ) DEFAULT 'pending'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE bookings 
            MODIFY status ENUM(
                'pending',
                'paid',
                'cancelled'
            ) DEFAULT 'pending'
        ");
    }
};