<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE VIEW v_available_rooms AS
            SELECT 
                id,
                room_number,
                block_name,
                type,
                capacity,
                current_occupancy,
                status,
                price_per_month,
                (capacity - current_occupancy) as available_slots
            FROM rooms
            WHERE current_occupancy < capacity
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP VIEW IF EXISTS v_available_rooms");
    }
};
