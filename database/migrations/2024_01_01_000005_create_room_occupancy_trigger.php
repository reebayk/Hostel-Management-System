<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Create trigger for INSERT on allocations table
        DB::unprepared("
            CREATE TRIGGER trg_allocation_insert
            ON allocations
            AFTER INSERT
            AS
            BEGIN
                SET NOCOUNT ON;
                
                UPDATE rooms
                SET current_occupancy = (
                    SELECT COUNT(*) 
                    FROM allocations 
                    WHERE room_id = rooms.id 
                    AND status = 'active'
                ),
                status = CASE 
                    WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity 
                    THEN 'full' 
                    ELSE 'available' 
                END
                WHERE id IN (SELECT room_id FROM inserted);
            END
        ");
        
        // Create trigger for UPDATE on allocations table
        DB::unprepared("
            CREATE TRIGGER trg_allocation_update
            ON allocations
            AFTER UPDATE
            AS
            BEGIN
                SET NOCOUNT ON;
                
                UPDATE rooms
                SET current_occupancy = (
                    SELECT COUNT(*) 
                    FROM allocations 
                    WHERE room_id = rooms.id 
                    AND status = 'active'
                ),
                status = CASE 
                    WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity 
                    THEN 'full' 
                    ELSE 'available' 
                END
                WHERE id IN (SELECT room_id FROM inserted UNION SELECT room_id FROM deleted);
            END
        ");
        
        // Create trigger for DELETE on allocations table
        DB::unprepared("
            CREATE TRIGGER trg_allocation_delete
            ON allocations
            AFTER DELETE
            AS
            BEGIN
                SET NOCOUNT ON;
                
                UPDATE rooms
                SET current_occupancy = (
                    SELECT COUNT(*) 
                    FROM allocations 
                    WHERE room_id = rooms.id 
                    AND status = 'active'
                ),
                status = CASE 
                    WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity 
                    THEN 'full' 
                    ELSE 'available' 
                END
                WHERE id IN (SELECT room_id FROM deleted);
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS trg_allocation_insert");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_allocation_update");
        DB::unprepared("DROP TRIGGER IF EXISTS trg_allocation_delete");
    }
};
