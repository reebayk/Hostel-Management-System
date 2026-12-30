-- =============================================
-- HOSTEL MANAGEMENT SYSTEM
-- Complete Database Schema and Operations
-- Database: MS SQL Server 2019+
-- Created: 2026
-- =============================================

-- =============================================
-- 1. DATABASE CREATION
-- =============================================

USE master;
GO

-- Drop database if exists (for clean installation)
IF EXISTS (SELECT name FROM sys.databases WHERE name = 'hostel_management')
BEGIN
    ALTER DATABASE hostel_management SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE hostel_management;
END
GO

-- Create new database
CREATE DATABASE hostel_management;
GO

USE hostel_management;
GO

PRINT 'Database created successfully';
GO

-- =============================================
-- 2. TABLE CREATION (Normalized Schema)
-- =============================================

-- Table: users
-- Purpose: Store all system users (Admin and Students)
CREATE TABLE users (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL,
    email NVARCHAR(255) NOT NULL UNIQUE,
    password NVARCHAR(255) NOT NULL,
    role NVARCHAR(20) NOT NULL DEFAULT 'student' CHECK (role IN ('admin', 'student')),
    phone NVARCHAR(20) NULL,
    cnic NVARCHAR(20) NULL,
    profile_photo NVARCHAR(255) NULL,
    remember_token NVARCHAR(100) NULL,
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE()
);
GO

-- Table: rooms
-- Purpose: Store hostel room information
CREATE TABLE rooms (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    room_number NVARCHAR(20) NOT NULL UNIQUE,
    block_name NVARCHAR(50) NOT NULL,
    type NVARCHAR(20) NOT NULL DEFAULT 'Non-AC' CHECK (type IN ('AC', 'Non-AC')),
    capacity INT NOT NULL DEFAULT 1,
    current_occupancy INT NOT NULL DEFAULT 0,
    status NVARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'full')),
    price_per_month DECIMAL(10, 2) NOT NULL,
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    CONSTRAINT CHK_rooms_price_positive CHECK (price_per_month > 0),
    CONSTRAINT CHK_rooms_occupancy CHECK (current_occupancy >= 0 AND current_occupancy <= capacity)
);
GO

-- Table: allocations
-- Purpose: Store student room allocations
CREATE TABLE allocations (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    student_id BIGINT NOT NULL,
    room_id BIGINT NOT NULL,
    join_date DATE NOT NULL,
    leave_date DATE NULL,
    status NVARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'completed')),
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_allocations_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT FK_allocations_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);
GO

-- Table: payments
-- Purpose: Track student payment records
CREATE TABLE payments (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    student_id BIGINT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    billing_month NVARCHAR(20) NOT NULL, -- Format: YYYY-MM
    status NVARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'paid')),
    transaction_id NVARCHAR(255) NULL,
    payment_date DATE NULL,
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_payments_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT UQ_payments_student_month UNIQUE (student_id, billing_month)
);
GO

-- Table: complaints
-- Purpose: Store student complaints
CREATE TABLE complaints (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    student_id BIGINT NOT NULL,
    title NVARCHAR(255) NOT NULL,
    description NVARCHAR(MAX) NOT NULL,
    status NVARCHAR(20) NOT NULL DEFAULT 'open' CHECK (status IN ('open', 'in-progress', 'resolved')),
    priority NVARCHAR(20) NOT NULL DEFAULT 'medium' CHECK (priority IN ('low', 'medium', 'high')),
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_complaints_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

-- Table: password_reset_tokens
-- Purpose: Store password reset tokens
CREATE TABLE password_reset_tokens (
    email NVARCHAR(255) PRIMARY KEY,
    token NVARCHAR(255) NOT NULL,
    created_at DATETIME2 NULL
);
GO

-- Table: sessions
-- Purpose: Store user sessions
CREATE TABLE sessions (
    id NVARCHAR(255) PRIMARY KEY,
    user_id BIGINT NULL,
    ip_address NVARCHAR(45) NULL,
    user_agent NVARCHAR(MAX) NULL,
    payload NVARCHAR(MAX) NOT NULL,
    last_activity INT NOT NULL
);
GO

-- Table: migrations
-- Purpose: Track Laravel migrations
CREATE TABLE migrations (
    id INT IDENTITY(1,1) PRIMARY KEY,
    migration NVARCHAR(255) NOT NULL,
    batch INT NOT NULL
);
GO

PRINT 'All tables created successfully';
GO

-- =============================================
-- 3. INDEXES FOR PERFORMANCE
-- =============================================

-- Index on allocations for faster queries
CREATE INDEX IDX_allocations_student_status ON allocations(student_id, status);
CREATE INDEX IDX_allocations_room_status ON allocations(room_id, status);
GO

-- Index on payments for faster queries
CREATE INDEX IDX_payments_status_month ON payments(status, billing_month);
GO

-- Index on complaints for faster queries
CREATE INDEX IDX_complaints_student_status ON complaints(student_id, status);
CREATE INDEX IDX_complaints_status ON complaints(status);
GO

-- Index on sessions for faster lookups
CREATE INDEX IDX_sessions_user_id ON sessions(user_id);
CREATE INDEX IDX_sessions_last_activity ON sessions(last_activity);
GO

PRINT 'Indexes created successfully';
GO

-- =============================================
-- 4. SQL SERVER TRIGGERS (Automatic Operations)
-- =============================================

-- Trigger: Update room occupancy after allocation INSERT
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
    END,
    updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM inserted);
END
GO

-- Trigger: Update room occupancy after allocation UPDATE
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
    END,
    updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM inserted UNION SELECT room_id FROM deleted);
END
GO

-- Trigger: Update room occupancy after allocation DELETE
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
    END,
    updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM deleted);
END
GO

PRINT 'Triggers created successfully';
GO

-- =============================================
-- 5. DATABASE VIEWS (Optimized Queries)
-- =============================================

-- View: Available Rooms
-- Purpose: Show only rooms with available capacity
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
    (capacity - current_occupancy) as available_slots,
    created_at,
    updated_at
FROM rooms
WHERE current_occupancy < capacity;
GO

PRINT 'Views created successfully';
GO

-- =============================================
-- 6. SAMPLE DATA INSERTION (Seeding)
-- =============================================

PRINT 'Starting data insertion...';
GO

-- Insert Admin User
INSERT INTO users (name, email, password, role, phone, cnic, created_at, updated_at)
VALUES 
('Admin User', 'admin@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'admin', '0300-1234567', '12345-1234567-1', GETDATE(), GETDATE());
GO

-- Insert Student Users
INSERT INTO users (name, email, password, role, phone, cnic, created_at, updated_at)
VALUES 
('Student 1', 'student1@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234561', '12345-1234561-1', GETDATE(), GETDATE()),
('Student 2', 'student2@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234562', '12345-1234562-1', GETDATE(), GETDATE()),
('Student 3', 'student3@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234563', '12345-1234563-1', GETDATE(), GETDATE()),
('Student 4', 'student4@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234564', '12345-1234564-1', GETDATE(), GETDATE()),
('Student 5', 'student5@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234565', '12345-1234565-1', GETDATE(), GETDATE()),
('Student 6', 'student6@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234566', '12345-1234566-1', GETDATE(), GETDATE()),
('Student 7', 'student7@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234567', '12345-1234567-1', GETDATE(), GETDATE()),
('Student 8', 'student8@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234568', '12345-1234568-1', GETDATE(), GETDATE()),
('Student 9', 'student9@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234569', '12345-1234569-1', GETDATE(), GETDATE()),
('Student 10', 'student10@hostel.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5jwH3z9K7/8Zm', 'student', '0300-1234560', '12345-1234560-1', GETDATE(), GETDATE());
GO

PRINT 'Users inserted successfully';
GO

-- Insert Rooms (Block A - AC Rooms)
INSERT INTO rooms (room_number, block_name, type, capacity, price_per_month, created_at, updated_at)
VALUES 
('A1', 'Block A', 'AC', 2, 10000.00, GETDATE(), GETDATE()),
('A2', 'Block A', 'AC', 2, 10500.00, GETDATE(), GETDATE()),
('A3', 'Block A', 'AC', 1, 9500.00, GETDATE(), GETDATE()),
('A4', 'Block A', 'AC', 2, 11000.00, GETDATE(), GETDATE()),
('A5', 'Block A', 'AC', 3, 12000.00, GETDATE(), GETDATE()),
('A6', 'Block A', 'Non-AC', 2, 6000.00, GETDATE(), GETDATE()),
('A7', 'Block A', 'Non-AC', 2, 6500.00, GETDATE(), GETDATE()),
('A8', 'Block A', 'Non-AC', 1, 5500.00, GETDATE(), GETDATE()),
('A9', 'Block A', 'Non-AC', 3, 7000.00, GETDATE(), GETDATE()),
('A10', 'Block A', 'Non-AC', 2, 6200.00, GETDATE(), GETDATE());
GO

-- Insert Rooms (Block B)
INSERT INTO rooms (room_number, block_name, type, capacity, price_per_month, created_at, updated_at)
VALUES 
('B1', 'Block B', 'AC', 2, 10200.00, GETDATE(), GETDATE()),
('B2', 'Block B', 'AC', 1, 9800.00, GETDATE(), GETDATE()),
('B3', 'Block B', 'AC', 2, 10800.00, GETDATE(), GETDATE()),
('B4', 'Block B', 'AC', 2, 10300.00, GETDATE(), GETDATE()),
('B5', 'Block B', 'AC', 3, 11500.00, GETDATE(), GETDATE()),
('B6', 'Block B', 'Non-AC', 2, 6100.00, GETDATE(), GETDATE()),
('B7', 'Block B', 'Non-AC', 2, 6400.00, GETDATE(), GETDATE()),
('B8', 'Block B', 'Non-AC', 1, 5800.00, GETDATE(), GETDATE()),
('B9', 'Block B', 'Non-AC', 2, 6300.00, GETDATE(), GETDATE()),
('B10', 'Block B', 'Non-AC', 3, 6900.00, GETDATE(), GETDATE());
GO

-- Insert Rooms (Block C)
INSERT INTO rooms (room_number, block_name, type, capacity, price_per_month, created_at, updated_at)
VALUES 
('C1', 'Block C', 'AC', 2, 9800.00, GETDATE(), GETDATE()),
('C2', 'Block C', 'AC', 2, 10400.00, GETDATE(), GETDATE()),
('C3', 'Block C', 'AC', 1, 9200.00, GETDATE(), GETDATE()),
('C4', 'Block C', 'AC', 2, 10600.00, GETDATE(), GETDATE()),
('C5', 'Block C', 'AC', 3, 11800.00, GETDATE(), GETDATE()),
('C6', 'Block C', 'Non-AC', 2, 5900.00, GETDATE(), GETDATE()),
('C7', 'Block C', 'Non-AC', 2, 6600.00, GETDATE(), GETDATE()),
('C8', 'Block C', 'Non-AC', 1, 5600.00, GETDATE(), GETDATE()),
('C9', 'Block C', 'Non-AC', 2, 6250.00, GETDATE(), GETDATE()),
('C10', 'Block C', 'Non-AC', 3, 7200.00, GETDATE(), GETDATE());
GO

-- Insert Rooms (Block D)
INSERT INTO rooms (room_number, block_name, type, capacity, price_per_month, created_at, updated_at)
VALUES 
('D1', 'Block D', 'AC', 2, 10100.00, GETDATE(), GETDATE()),
('D2', 'Block D', 'AC', 1, 9600.00, GETDATE(), GETDATE()),
('D3', 'Block D', 'AC', 2, 10700.00, GETDATE(), GETDATE()),
('D4', 'Block D', 'AC', 2, 10900.00, GETDATE(), GETDATE()),
('D5', 'Block D', 'AC', 3, 11200.00, GETDATE(), GETDATE()),
('D6', 'Block D', 'Non-AC', 2, 6050.00, GETDATE(), GETDATE()),
('D7', 'Block D', 'Non-AC', 2, 6350.00, GETDATE(), GETDATE()),
('D8', 'Block D', 'Non-AC', 1, 5700.00, GETDATE(), GETDATE()),
('D9', 'Block D', 'Non-AC', 2, 6150.00, GETDATE(), GETDATE()),
('D10', 'Block D', 'Non-AC', 3, 7100.00, GETDATE(), GETDATE());
GO

PRINT 'Rooms inserted successfully';
GO

-- Insert Allocations (6 students allocated to rooms)
INSERT INTO allocations (student_id, room_id, join_date, status, created_at, updated_at)
VALUES 
(2, 1, '2025-09-01', 'active', GETDATE(), GETDATE()),  -- Student 1 -> Room A1
(3, 2, '2025-10-01', 'active', GETDATE(), GETDATE()),  -- Student 2 -> Room A2
(4, 3, '2025-08-15', 'active', GETDATE(), GETDATE()),  -- Student 3 -> Room A3
(5, 4, '2025-11-01', 'active', GETDATE(), GETDATE()),  -- Student 4 -> Room A4
(6, 5, '2025-07-20', 'active', GETDATE(), GETDATE()),  -- Student 5 -> Room A5
(7, 6, '2025-09-10', 'active', GETDATE(), GETDATE());  -- Student 6 -> Room A6
GO

PRINT 'Allocations inserted successfully';
PRINT 'Note: Triggers automatically updated room occupancy';
GO

-- Insert Payments for allocated students
INSERT INTO payments (student_id, amount, billing_month, status, transaction_id, payment_date, created_at, updated_at)
VALUES 
-- Student 1 Payments
(2, 10000.00, '2025-09', 'paid', 'TXN10001', '2025-09-05', GETDATE(), GETDATE()),
(2, 10000.00, '2025-10', 'paid', 'TXN10002', '2025-10-05', GETDATE(), GETDATE()),
(2, 10000.00, '2025-11', 'paid', 'TXN10003', '2025-11-05', GETDATE(), GETDATE()),
(2, 10000.00, '2025-12', 'paid', 'TXN10004', '2025-12-05', GETDATE(), GETDATE()),
(2, 10000.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE()),

-- Student 2 Payments
(3, 10500.00, '2025-10', 'paid', 'TXN20001', '2025-10-08', GETDATE(), GETDATE()),
(3, 10500.00, '2025-11', 'paid', 'TXN20002', '2025-11-08', GETDATE(), GETDATE()),
(3, 10500.00, '2025-12', 'pending', NULL, NULL, GETDATE(), GETDATE()),
(3, 10500.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE()),

-- Student 3 Payments
(4, 9500.00, '2025-09', 'paid', 'TXN30001', '2025-09-12', GETDATE(), GETDATE()),
(4, 9500.00, '2025-10', 'paid', 'TXN30002', '2025-10-12', GETDATE(), GETDATE()),
(4, 9500.00, '2025-11', 'paid', 'TXN30003', '2025-11-12', GETDATE(), GETDATE()),
(4, 9500.00, '2025-12', 'paid', 'TXN30004', '2025-12-12', GETDATE(), GETDATE()),
(4, 9500.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE()),

-- Student 4 Payments
(5, 11000.00, '2025-11', 'paid', 'TXN40001', '2025-11-15', GETDATE(), GETDATE()),
(5, 11000.00, '2025-12', 'paid', 'TXN40002', '2025-12-15', GETDATE(), GETDATE()),
(5, 11000.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE()),

-- Student 5 Payments
(6, 12000.00, '2025-09', 'paid', 'TXN50001', '2025-09-20', GETDATE(), GETDATE()),
(6, 12000.00, '2025-10', 'paid', 'TXN50002', '2025-10-20', GETDATE(), GETDATE()),
(6, 12000.00, '2025-11', 'pending', NULL, NULL, GETDATE(), GETDATE()),
(6, 12000.00, '2025-12', 'pending', NULL, NULL, GETDATE(), GETDATE()),
(6, 12000.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE()),

-- Student 6 Payments
(7, 6000.00, '2025-09', 'paid', 'TXN60001', '2025-09-18', GETDATE(), GETDATE()),
(7, 6000.00, '2025-10', 'paid', 'TXN60002', '2025-10-18', GETDATE(), GETDATE()),
(7, 6000.00, '2025-11', 'paid', 'TXN60003', '2025-11-18', GETDATE(), GETDATE()),
(7, 6000.00, '2025-12', 'pending', NULL, NULL, GETDATE(), GETDATE()),
(7, 6000.00, '2026-01', 'pending', NULL, NULL, GETDATE(), GETDATE());
GO

PRINT 'Payments inserted successfully';
GO

-- Insert Complaints
INSERT INTO complaints (student_id, title, description, status, priority, created_at, updated_at)
VALUES 
(2, 'Water Supply Issue', 'There is no water supply in my room for the past two days. This is causing serious inconvenience.', 'in-progress', 'high', GETDATE(), GETDATE()),
(2, 'Internet Connectivity', 'The internet connection is very slow and keeps disconnecting frequently.', 'open', 'medium', GETDATE(), GETDATE()),

(3, 'Electricity Problem', 'The electricity keeps going out frequently in our block. Power cuts happen multiple times a day.', 'open', 'high', GETDATE(), GETDATE()),
(3, 'Room Cleanliness', 'The room needs proper cleaning and maintenance. It has not been cleaned for weeks.', 'resolved', 'low', GETDATE(), GETDATE()),

(4, 'AC Not Working', 'The air conditioner is not cooling properly. It makes noise but does not cool the room.', 'in-progress', 'high', GETDATE(), GETDATE()),

(5, 'Maintenance Required', 'The ceiling fan is not working properly and needs repair. It is making strange sounds.', 'open', 'medium', GETDATE(), GETDATE()),
(5, 'Plumbing Issue', 'There is a water leakage in the bathroom. Water is seeping through the floor.', 'in-progress', 'high', GETDATE(), GETDATE()),

(6, 'Noise Complaint', 'There is excessive noise during study hours from the neighboring rooms.', 'open', 'medium', GETDATE(), GETDATE()),

(7, 'Door Lock Problem', 'The door lock is broken and needs immediate replacement for security reasons.', 'resolved', 'high', GETDATE(), GETDATE()),
(7, 'Window Repair', 'The window glass is cracked and needs replacement.', 'open', 'low', GETDATE(), GETDATE());
GO

PRINT 'Complaints inserted successfully';
GO

-- =============================================
-- 7. VERIFICATION QUERIES
-- =============================================

PRINT '';
PRINT '==============================================';
PRINT 'DATABASE SETUP COMPLETED SUCCESSFULLY!';
PRINT '==============================================';
PRINT '';

-- Display summary statistics
PRINT 'DATABASE SUMMARY:';
PRINT '-----------------';

SELECT 'Total Users' as Statistic, COUNT(*) as Count FROM users
UNION ALL
SELECT 'Admin Users', COUNT(*) FROM users WHERE role = 'admin'
UNION ALL
SELECT 'Student Users', COUNT(*) FROM users WHERE role = 'student'
UNION ALL
SELECT 'Total Rooms', COUNT(*) FROM rooms
UNION ALL
SELECT 'Available Rooms', COUNT(*) FROM rooms WHERE status = 'available'
UNION ALL
SELECT 'Full Rooms', COUNT(*) FROM rooms WHERE status = 'full'
UNION ALL
SELECT 'Active Allocations', COUNT(*) FROM allocations WHERE status = 'active'
UNION ALL
SELECT 'Total Payments', COUNT(*) FROM payments
UNION ALL
SELECT 'Pending Payments', COUNT(*) FROM payments WHERE status = 'pending'
UNION ALL
SELECT 'Paid Payments', COUNT(*) FROM payments WHERE status = 'paid'
UNION ALL
SELECT 'Total Complaints', COUNT(*) FROM complaints
UNION ALL
SELECT 'Open Complaints', COUNT(*) FROM complaints WHERE status = 'open';
GO

PRINT '';
PRINT 'VERIFICATION CHECKS:';
PRINT '--------------------';

-- Check if triggers exist
SELECT 'Triggers Created' as Check_Type, COUNT(*) as Count 
FROM sys.triggers 
WHERE type = 'TR' AND name LIKE 'trg_allocation%';
GO

-- Check if view exists
SELECT 'Views Created' as Check_Type, COUNT(*) as Count 
FROM INFORMATION_SCHEMA.VIEWS 
WHERE TABLE_NAME = 'v_available_rooms';
GO

-- Test the view
PRINT '';
PRINT 'AVAILABLE ROOMS (from view):';
SELECT room_number, block_name, type, available_slots, price_per_month 
FROM v_available_rooms 
ORDER BY block_name, room_number;
GO

-- Display room occupancy status
PRINT '';
PRINT 'ROOM OCCUPANCY STATUS:';
SELECT 
    room_number,
    block_name,
    type,
    capacity,
    current_occupancy,
    status,
    (capacity - current_occupancy) as available_slots
FROM rooms
WHERE current_occupancy > 0
ORDER BY block_name, room_number;
GO

PRINT '';
PRINT '==============================================';
PRINT 'LOGIN CREDENTIALS:';
PRINT '==============================================';
PRINT 'Admin: admin@hostel.com / password';
PRINT 'Students: student1@hostel.com to student10@hostel.com / password';
PRINT '';
PRINT 'Note: Password hash is for "password"';
PRINT '==============================================';
PRINT '';
PRINT 'Database is ready for use!';
PRINT 'All tables, triggers, views, and sample data have been created.';
PRINT '';
GO
