-- =============================================
-- HOSTEL MANAGEMENT SYSTEM - SCHEMA ONLY
-- Database Schema (Tables, Triggers, Views)
-- No Sample Data
-- =============================================

USE master;
GO

-- Drop and Create Database
IF EXISTS (SELECT name FROM sys.databases WHERE name = 'hostel_management')
BEGIN
    ALTER DATABASE hostel_management SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE hostel_management;
END
GO

CREATE DATABASE hostel_management;
GO

USE hostel_management;
GO

-- =============================================
-- TABLE DEFINITIONS
-- =============================================

-- Users Table (Admin & Students)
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

-- Rooms Table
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

-- Allocations Table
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

-- Payments Table
CREATE TABLE payments (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    student_id BIGINT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    billing_month NVARCHAR(20) NOT NULL,
    status NVARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'paid')),
    transaction_id NVARCHAR(255) NULL,
    payment_date DATE NULL,
    created_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME2 NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_payments_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT UQ_payments_student_month UNIQUE (student_id, billing_month)
);
GO

-- Complaints Table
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

-- Supporting Tables
CREATE TABLE password_reset_tokens (
    email NVARCHAR(255) PRIMARY KEY,
    token NVARCHAR(255) NOT NULL,
    created_at DATETIME2 NULL
);
GO

CREATE TABLE sessions (
    id NVARCHAR(255) PRIMARY KEY,
    user_id BIGINT NULL,
    ip_address NVARCHAR(45) NULL,
    user_agent NVARCHAR(MAX) NULL,
    payload NVARCHAR(MAX) NOT NULL,
    last_activity INT NOT NULL
);
GO

CREATE TABLE migrations (
    id INT IDENTITY(1,1) PRIMARY KEY,
    migration NVARCHAR(255) NOT NULL,
    batch INT NOT NULL
);
GO

-- =============================================
-- INDEXES
-- =============================================

CREATE INDEX IDX_allocations_student_status ON allocations(student_id, status);
CREATE INDEX IDX_allocations_room_status ON allocations(room_id, status);
CREATE INDEX IDX_payments_status_month ON payments(status, billing_month);
CREATE INDEX IDX_complaints_student_status ON complaints(student_id, status);
CREATE INDEX IDX_complaints_status ON complaints(status);
CREATE INDEX IDX_sessions_user_id ON sessions(user_id);
CREATE INDEX IDX_sessions_last_activity ON sessions(last_activity);
GO

-- =============================================
-- TRIGGERS (Automatic Room Occupancy Management)
-- =============================================

CREATE TRIGGER trg_allocation_insert
ON allocations
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE rooms
    SET current_occupancy = (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active'),
        status = CASE WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity THEN 'full' ELSE 'available' END,
        updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM inserted);
END
GO

CREATE TRIGGER trg_allocation_update
ON allocations
AFTER UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE rooms
    SET current_occupancy = (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active'),
        status = CASE WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity THEN 'full' ELSE 'available' END,
        updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM inserted UNION SELECT room_id FROM deleted);
END
GO

CREATE TRIGGER trg_allocation_delete
ON allocations
AFTER DELETE
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE rooms
    SET current_occupancy = (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active'),
        status = CASE WHEN (SELECT COUNT(*) FROM allocations WHERE room_id = rooms.id AND status = 'active') >= capacity THEN 'full' ELSE 'available' END,
        updated_at = GETDATE()
    WHERE id IN (SELECT room_id FROM deleted);
END
GO

-- =============================================
-- VIEWS
-- =============================================

CREATE VIEW v_available_rooms AS
SELECT 
    id, room_number, block_name, type, capacity, current_occupancy, status, price_per_month,
    (capacity - current_occupancy) as available_slots, created_at, updated_at
FROM rooms
WHERE current_occupancy < capacity;
GO

PRINT 'Schema created successfully!';
GO
