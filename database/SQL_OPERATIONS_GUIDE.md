# SQL Operations Guide - Hostel Management System

## Quick Reference for Common Database Operations

### 1. Installation

Execute the complete script:
```sql
-- Run in SQL Server Management Studio or Azure Data Studio
-- File: hostel_management_complete.sql
```

For schema only (no data):
```sql
-- File: hostel_management_schema_only.sql
```

---

## 2. Table Operations

### Users Table

**Insert New Admin:**
```sql
INSERT INTO users (name, email, password, role, phone, cnic)
VALUES ('New Admin', 'newadmin@hostel.com', '$2y$12$...', 'admin', '0300-9999999', '12345-9999999-1');
```

**Insert New Student:**
```sql
INSERT INTO users (name, email, password, role, phone, cnic)
VALUES ('New Student', 'newstudent@hostel.com', '$2y$12$...', 'student', '0300-8888888', '12345-8888888-1');
```

**Find User by Email:**
```sql
SELECT * FROM users WHERE email = 'admin@hostel.com';
```

**List All Students:**
```sql
SELECT id, name, email, phone, cnic 
FROM users 
WHERE role = 'student'
ORDER BY name;
```

---

### Rooms Table

**Insert New Room:**
```sql
INSERT INTO rooms (room_number, block_name, type, capacity, price_per_month)
VALUES ('E1', 'Block E', 'AC', 2, 10500.00);
```

**Find Available Rooms:**
```sql
SELECT room_number, block_name, type, capacity, current_occupancy, price_per_month
FROM rooms
WHERE status = 'available'
ORDER BY block_name, room_number;
```

**Using the View (Better Performance):**
```sql
SELECT room_number, block_name, type, available_slots, price_per_month
FROM v_available_rooms
ORDER BY price_per_month;
```

**Find AC Rooms Only:**
```sql
SELECT * FROM rooms WHERE type = 'AC' AND status = 'available';
```

**Update Room Price:**
```sql
UPDATE rooms 
SET price_per_month = 11000.00, updated_at = GETDATE()
WHERE room_number = 'A1';
```

**Get Room with Occupants:**
```sql
SELECT 
    r.room_number,
    r.block_name,
    r.capacity,
    r.current_occupancy,
    u.name as student_name,
    u.email as student_email
FROM rooms r
LEFT JOIN allocations a ON r.id = a.room_id AND a.status = 'active'
LEFT JOIN users u ON a.student_id = u.id
WHERE r.room_number = 'A1';
```

---

### Allocations Table

**Allocate Student to Room:**
```sql
INSERT INTO allocations (student_id, room_id, join_date, status)
VALUES (8, 7, '2026-01-15', 'active');
-- Triggers will automatically update room occupancy!
```

**View Active Allocations:**
```sql
SELECT 
    u.name as student_name,
    r.room_number,
    r.block_name,
    a.join_date,
    a.status
FROM allocations a
JOIN users u ON a.student_id = u.id
JOIN rooms r ON a.room_id = r.id
WHERE a.status = 'active'
ORDER BY r.block_name, r.room_number;
```

**Complete an Allocation (Student Leaving):**
```sql
UPDATE allocations
SET status = 'completed', 
    leave_date = GETDATE(), 
    updated_at = GETDATE()
WHERE id = 1;
-- Trigger will automatically free up room space!
```

**Check if Student Already Allocated:**
```sql
SELECT * FROM allocations 
WHERE student_id = 2 AND status = 'active';
```

**Get Student's Allocation History:**
```sql
SELECT 
    r.room_number,
    r.block_name,
    a.join_date,
    a.leave_date,
    a.status,
    DATEDIFF(day, a.join_date, ISNULL(a.leave_date, GETDATE())) as days_stayed
FROM allocations a
JOIN rooms r ON a.room_id = r.id
WHERE a.student_id = 2
ORDER BY a.join_date DESC;
```

---

### Payments Table

**Create Payment Record:**
```sql
INSERT INTO payments (student_id, amount, billing_month, status)
VALUES (2, 10000.00, '2026-02', 'pending');
```

**Generate Bulk Payments for All Active Students:**
```sql
INSERT INTO payments (student_id, amount, billing_month, status)
SELECT 
    a.student_id,
    r.price_per_month,
    '2026-02',
    'pending'
FROM allocations a
JOIN rooms r ON a.room_id = r.id
WHERE a.status = 'active'
AND NOT EXISTS (
    SELECT 1 FROM payments p 
    WHERE p.student_id = a.student_id 
    AND p.billing_month = '2026-02'
);
```

**Mark Payment as Paid:**
```sql
UPDATE payments
SET status = 'paid',
    transaction_id = 'TXN12345',
    payment_date = GETDATE(),
    updated_at = GETDATE()
WHERE id = 1;
```

**View Pending Payments:**
```sql
SELECT 
    u.name as student_name,
    u.email,
    p.amount,
    p.billing_month,
    p.status
FROM payments p
JOIN users u ON p.student_id = u.id
WHERE p.status = 'pending'
ORDER BY p.billing_month DESC, u.name;
```

**Get Student's Payment History:**
```sql
SELECT 
    billing_month,
    amount,
    status,
    transaction_id,
    payment_date
FROM payments
WHERE student_id = 2
ORDER BY billing_month DESC;
```

**Calculate Total Revenue:**
```sql
SELECT 
    SUM(amount) as total_revenue,
    COUNT(*) as total_payments
FROM payments
WHERE status = 'paid';
```

**Monthly Revenue Report:**
```sql
SELECT 
    billing_month,
    SUM(amount) as total_collected,
    COUNT(*) as payments_received,
    SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending_amount
FROM payments
GROUP BY billing_month
ORDER BY billing_month DESC;
```

---

### Complaints Table

**Submit New Complaint:**
```sql
INSERT INTO complaints (student_id, title, description, priority, status)
VALUES (2, 'AC Maintenance Required', 'The AC unit is making loud noise and not cooling properly.', 'high', 'open');
```

**View All Open Complaints:**
```sql
SELECT 
    c.id,
    u.name as student_name,
    u.email,
    c.title,
    c.description,
    c.priority,
    c.status,
    c.created_at
FROM complaints c
JOIN users u ON c.student_id = u.id
WHERE c.status IN ('open', 'in-progress')
ORDER BY 
    CASE c.priority 
        WHEN 'high' THEN 1 
        WHEN 'medium' THEN 2 
        WHEN 'low' THEN 3 
    END,
    c.created_at;
```

**Update Complaint Status:**
```sql
UPDATE complaints
SET status = 'in-progress',
    updated_at = GETDATE()
WHERE id = 1;
```

**Resolve Complaint:**
```sql
UPDATE complaints
SET status = 'resolved',
    updated_at = GETDATE()
WHERE id = 1;
```

**Get Student's Complaints:**
```sql
SELECT title, description, status, priority, created_at
FROM complaints
WHERE student_id = 2
ORDER BY created_at DESC;
```

---

## 3. Complex Queries

### Dashboard Statistics

**Admin Dashboard Stats:**
```sql
SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'student') as total_students,
    (SELECT COUNT(*) FROM rooms) as total_rooms,
    (SELECT COUNT(*) FROM rooms WHERE status = 'available') as available_rooms,
    (SELECT COUNT(*) FROM allocations WHERE status = 'active') as active_allocations,
    (SELECT COUNT(*) FROM payments WHERE status = 'pending') as pending_payments,
    (SELECT COUNT(*) FROM complaints WHERE status = 'open') as open_complaints,
    (SELECT SUM(amount) FROM payments WHERE status = 'paid') as total_revenue;
```

**Student Dashboard Stats:**
```sql
DECLARE @student_id BIGINT = 2;

SELECT 
    (SELECT COUNT(*) FROM payments WHERE student_id = @student_id) as total_payments,
    (SELECT COUNT(*) FROM payments WHERE student_id = @student_id AND status = 'pending') as pending_payments,
    (SELECT SUM(amount) FROM payments WHERE student_id = @student_id AND status = 'paid') as total_paid,
    (SELECT COUNT(*) FROM complaints WHERE student_id = @student_id) as total_complaints,
    (SELECT COUNT(*) FROM complaints WHERE student_id = @student_id AND status != 'resolved') as pending_complaints;
```

### Room Occupancy Report

```sql
SELECT 
    block_name,
    COUNT(*) as total_rooms,
    SUM(capacity) as total_capacity,
    SUM(current_occupancy) as total_occupied,
    SUM(capacity - current_occupancy) as total_available,
    CAST(SUM(current_occupancy) * 100.0 / SUM(capacity) AS DECIMAL(5,2)) as occupancy_percentage
FROM rooms
GROUP BY block_name
ORDER BY block_name;
```

### Student Financial Summary

```sql
SELECT 
    u.name,
    u.email,
    r.room_number,
    r.price_per_month as monthly_rent,
    COUNT(p.id) as total_payment_records,
    SUM(CASE WHEN p.status = 'paid' THEN p.amount ELSE 0 END) as total_paid,
    SUM(CASE WHEN p.status = 'pending' THEN p.amount ELSE 0 END) as total_pending
FROM users u
JOIN allocations a ON u.id = a.student_id AND a.status = 'active'
JOIN rooms r ON a.room_id = r.id
LEFT JOIN payments p ON u.id = p.student_id
WHERE u.role = 'student'
GROUP BY u.name, u.email, r.room_number, r.price_per_month
ORDER BY u.name;
```

---

## 4. Trigger Verification

### Check if Triggers Exist

```sql
SELECT name, type_desc, create_date, modify_date
FROM sys.triggers
WHERE type = 'TR'
AND name LIKE 'trg_allocation%';
```

### Test Trigger Functionality

```sql
-- Before allocation
SELECT room_number, current_occupancy, status FROM rooms WHERE id = 10;

-- Make allocation
INSERT INTO allocations (student_id, room_id, join_date, status)
VALUES (9, 10, GETDATE(), 'active');

-- Check after (occupancy should auto-update)
SELECT room_number, current_occupancy, status FROM rooms WHERE id = 10;
```

---

## 5. View Operations

### Query Available Rooms View

```sql
-- Simple query
SELECT * FROM v_available_rooms
ORDER BY price_per_month;

-- Filter by type
SELECT * FROM v_available_rooms
WHERE type = 'AC'
ORDER BY available_slots DESC, price_per_month;

-- Get cheapest available rooms
SELECT TOP 5 
    room_number, 
    block_name, 
    type, 
    available_slots, 
    price_per_month
FROM v_available_rooms
ORDER BY price_per_month;
```

---

## 6. Maintenance Queries

### Database Cleanup

**Delete Old Completed Allocations (older than 1 year):**
```sql
DELETE FROM allocations
WHERE status = 'completed'
AND leave_date < DATEADD(year, -1, GETDATE());
```

**Archive Old Payments:**
```sql
-- Create archive table first
SELECT * INTO payments_archive
FROM payments
WHERE billing_month < '2025-01';

-- Then delete from main table
DELETE FROM payments
WHERE billing_month < '2025-01';
```

### Reset Demo Data

```sql
-- WARNING: This deletes all data!
TRUNCATE TABLE complaints;
TRUNCATE TABLE payments;
TRUNCATE TABLE allocations;
TRUNCATE TABLE rooms;
DELETE FROM users WHERE role = 'student';
-- Re-run the data insertion section from complete SQL file
```

---

## 7. Performance Tuning

### Check Index Usage

```sql
SELECT 
    OBJECT_NAME(s.object_id) AS TableName,
    i.name AS IndexName,
    s.user_seeks,
    s.user_scans,
    s.user_lookups,
    s.user_updates
FROM sys.dm_db_index_usage_stats s
JOIN sys.indexes i ON s.object_id = i.object_id AND s.index_id = i.index_id
WHERE OBJECTPROPERTY(s.object_id, 'IsUserTable') = 1
ORDER BY s.user_seeks + s.user_scans + s.user_lookups DESC;
```

### Check Table Sizes

```sql
SELECT 
    t.NAME AS TableName,
    p.rows AS RowCounts,
    SUM(a.total_pages) * 8 AS TotalSpaceKB, 
    SUM(a.used_pages) * 8 AS UsedSpaceKB
FROM sys.tables t
JOIN sys.indexes i ON t.OBJECT_ID = i.object_id
JOIN sys.partitions p ON i.object_id = p.OBJECT_ID AND i.index_id = p.index_id
JOIN sys.allocation_units a ON p.partition_id = a.container_id
GROUP BY t.Name, p.Rows
ORDER BY TotalSpaceKB DESC;
```

---

## 8. Backup and Restore

### Backup Database

```sql
BACKUP DATABASE hostel_management
TO DISK = 'C:\Backups\hostel_management_backup.bak'
WITH FORMAT, COMPRESSION;
```

### Restore Database

```sql
USE master;
GO

RESTORE DATABASE hostel_management
FROM DISK = 'C:\Backups\hostel_management_backup.bak'
WITH REPLACE;
GO
```

---

## 9. Common Scenarios

### Scenario 1: Student Checkout Process

```sql
-- 1. Complete the allocation
UPDATE allocations
SET status = 'completed',
    leave_date = GETDATE()
WHERE student_id = 2 AND status = 'active';

-- 2. Check for pending payments
SELECT * FROM payments
WHERE student_id = 2 AND status = 'pending';

-- 3. Room should automatically become available (trigger)
```

### Scenario 2: Monthly Billing Cycle

```sql
-- Generate payments for current month
DECLARE @billing_month NVARCHAR(20) = FORMAT(GETDATE(), 'yyyy-MM');

INSERT INTO payments (student_id, amount, billing_month, status)
SELECT 
    a.student_id,
    r.price_per_month,
    @billing_month,
    'pending'
FROM allocations a
JOIN rooms r ON a.room_id = r.id
WHERE a.status = 'active'
AND NOT EXISTS (
    SELECT 1 FROM payments 
    WHERE student_id = a.student_id 
    AND billing_month = @billing_month
);
```

---

## Quick Tips

1. **Always use transactions for critical operations**
2. **Triggers handle room occupancy automatically - don't update manually**
3. **Use the view `v_available_rooms` for better performance**
4. **Check constraints prevent invalid data**
5. **Foreign keys maintain referential integrity**

---

## Support Queries

### Find Students Without Rooms

```sql
SELECT u.id, u.name, u.email
FROM users u
LEFT JOIN allocations a ON u.id = a.student_id AND a.status = 'active'
WHERE u.role = 'student'
AND a.id IS NULL;
```

### Find Rooms Never Allocated

```sql
SELECT r.room_number, r.block_name, r.type
FROM rooms r
LEFT JOIN allocations a ON r.id = a.room_id
WHERE a.id IS NULL;
```

---

**For more information, refer to the complete SQL files in the database folder.**
