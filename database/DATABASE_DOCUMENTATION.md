# Hostel Management System - Database Documentation

## Entity Relationship Diagram (ERD)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        HOSTEL MANAGEMENT SYSTEM                              │
│                         Database Schema (ERD)                                │
└─────────────────────────────────────────────────────────────────────────────┘

┌──────────────────────┐
│       USERS          │
├──────────────────────┤
│ PK id (BIGINT)       │
│    name              │
│    email (UNIQUE)    │
│    password          │
│    role (ENUM)       │◄─────────────┐
│    phone             │              │
│    cnic              │              │  1:N
│    profile_photo     │              │
│    remember_token    │              │
│    created_at        │              │
│    updated_at        │              │
└──────────────────────┘              │
         │                            │
         │ 1:N                        │
         │                            │
         ▼                            │
┌──────────────────────┐              │
│    ALLOCATIONS       │              │
├──────────────────────┤              │
│ PK id (BIGINT)       │              │
│ FK student_id        │──────────────┘
│ FK room_id           │──────────┐
│    join_date         │          │
│    leave_date        │          │
│    status (ENUM)     │          │
│    created_at        │          │
│    updated_at        │          │
└──────────────────────┘          │
                                   │ N:1
         │                         │
         │                         │
         ▼                         ▼
┌──────────────────────┐   ┌──────────────────────┐
│     PAYMENTS         │   │       ROOMS          │
├──────────────────────┤   ├──────────────────────┤
│ PK id (BIGINT)       │   │ PK id (BIGINT)       │
│ FK student_id        │   │    room_number (UQ)  │
│    amount            │   │    block_name        │
│    billing_month     │   │    type (ENUM)       │
│    status (ENUM)     │   │    capacity          │
│    transaction_id    │   │    current_occupancy │
│    payment_date      │   │    status (ENUM)     │
│    created_at        │   │    price_per_month   │
│    updated_at        │   │    created_at        │
└──────────────────────┘   │    updated_at        │
                           └──────────────────────┘
         │                         │
         │                         │
         │                         ▼
         │                 ┌──────────────────────┐
         │                 │  v_available_rooms   │
         │                 │      (VIEW)          │
         │                 ├──────────────────────┤
         │                 │ All room fields +    │
         │                 │ available_slots      │
         │                 │ WHERE occupancy <    │
         │                 │       capacity       │
         │                 └──────────────────────┘
         │
         ▼
┌──────────────────────┐
│     COMPLAINTS       │
├──────────────────────┤
│ PK id (BIGINT)       │
│ FK student_id        │
│    title             │
│    description       │
│    status (ENUM)     │
│    priority (ENUM)   │
│    created_at        │
│    updated_at        │
└──────────────────────┘

┌─────────────────────────────────────────────────────────────────────────────┐
│                              TRIGGERS                                        │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  trg_allocation_insert  ──►  Fires AFTER INSERT on allocations             │
│                              Updates rooms.current_occupancy & status       │
│                                                                              │
│  trg_allocation_update  ──►  Fires AFTER UPDATE on allocations             │
│                              Updates rooms.current_occupancy & status       │
│                                                                              │
│  trg_allocation_delete  ──►  Fires AFTER DELETE on allocations             │
│                              Updates rooms.current_occupancy & status       │
│                                                                              │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## Table Descriptions

### 1. users
**Purpose:** Store all system users (both Admin and Students)

**Key Fields:**
- `id`: Primary key (auto-increment)
- `email`: Unique identifier for login
- `role`: Either 'admin' or 'student'
- `password`: Hashed password (bcrypt)

**Business Rules:**
- Email must be unique
- Role can only be 'admin' or 'student'
- One user can have multiple allocations (history)
- Students can have multiple payments and complaints

---

### 2. rooms
**Purpose:** Store hostel room information and availability

**Key Fields:**
- `id`: Primary key (auto-increment)
- `room_number`: Unique room identifier (e.g., 'A1', 'B2')
- `current_occupancy`: Automatically updated by triggers
- `status`: 'available' or 'full' (auto-updated)

**Business Rules:**
- Room number must be unique
- Price must be positive (CHECK constraint)
- Current occupancy cannot exceed capacity (CHECK constraint)
- Type can only be 'AC' or 'Non-AC'
- Status automatically changes based on occupancy

**Automatic Updates:**
- `current_occupancy` and `status` are updated by triggers when allocations change

---

### 3. allocations
**Purpose:** Track student room assignments

**Key Fields:**
- `student_id`: Foreign key to users table
- `room_id`: Foreign key to rooms table
- `status`: 'active' or 'completed'
- `leave_date`: NULL for active allocations

**Business Rules:**
- One student can only have one active allocation at a time
- When allocation status changes, room occupancy updates automatically
- Cascade delete: Deleting a user or room deletes related allocations

**Trigger Impact:**
- INSERT: Increases room occupancy
- UPDATE (status change): May increase or decrease occupancy
- DELETE: Decreases room occupancy

---

### 4. payments
**Purpose:** Track student payment records

**Key Fields:**
- `student_id`: Foreign key to users table
- `billing_month`: Format 'YYYY-MM' (e.g., '2026-01')
- `status`: 'pending' or 'paid'
- `transaction_id`: NULL for pending payments

**Business Rules:**
- One payment record per student per month (UNIQUE constraint)
- Status can only be 'pending' or 'paid'
- Transaction ID and payment date set when marked as paid
- Cascade delete: Deleting a user deletes their payments

---

### 5. complaints
**Purpose:** Store student complaints and track resolution

**Key Fields:**
- `student_id`: Foreign key to users table
- `status`: 'open', 'in-progress', or 'resolved'
- `priority`: 'low', 'medium', or 'high'

**Business Rules:**
- Status can be: open, in-progress, resolved
- Priority can be: low, medium, high
- Students can only view/delete their own complaints
- Cascade delete: Deleting a user deletes their complaints

---

## Database Views

### v_available_rooms
**Purpose:** Efficient query for available rooms

**Definition:**
```sql
SELECT id, room_number, block_name, type, capacity, 
       current_occupancy, status, price_per_month,
       (capacity - current_occupancy) as available_slots
FROM rooms
WHERE current_occupancy < capacity
```

**Usage:**
- Shows only rooms with available space
- Includes calculated `available_slots` field
- Automatically excludes full rooms
- Provides better query performance than filtering rooms table

---

## Triggers (Automatic Operations)

### 1. trg_allocation_insert
**Fires:** AFTER INSERT on allocations table
**Action:** Updates room occupancy when new allocation created

**Logic:**
```
1. Count active allocations for the room
2. Update current_occupancy
3. Set status to 'full' if occupancy >= capacity
4. Set status to 'available' if occupancy < capacity
```

### 2. trg_allocation_update
**Fires:** AFTER UPDATE on allocations table
**Action:** Updates room occupancy when allocation status changes

**Logic:**
- Handles both old and new rooms (in case room_id changed)
- Updates occupancy for all affected rooms
- Recalculates availability status

### 3. trg_allocation_delete
**Fires:** AFTER DELETE on allocations table
**Action:** Updates room occupancy when allocation deleted

**Logic:**
- Decreases occupancy count
- Updates room status to 'available' if space freed up

---

## Constraints and Rules

### CHECK Constraints

1. **rooms.price_per_month > 0**
   - Ensures price is always positive
   - Prevents free or negative pricing

2. **rooms: current_occupancy >= 0 AND current_occupancy <= capacity**
   - Ensures occupancy is valid
   - Prevents negative or overflow occupancy

3. **ENUM Constraints** (multiple tables)
   - Validates status, role, type, priority fields
   - Ensures data integrity

### UNIQUE Constraints

1. **users.email**
   - One email per user
   - Used for authentication

2. **rooms.room_number**
   - One unique room number
   - Prevents duplicate rooms

3. **payments (student_id, billing_month)**
   - One payment per student per month
   - Prevents duplicate billing

### FOREIGN KEY Constraints

All foreign keys use `ON DELETE CASCADE`:
- Deleting a user removes their allocations, payments, and complaints
- Deleting a room removes its allocations
- Maintains referential integrity

---

## Indexes (Performance Optimization)

```sql
-- Allocations
IDX_allocations_student_status (student_id, status)
IDX_allocations_room_status (room_id, status)

-- Payments
IDX_payments_status_month (status, billing_month)

-- Complaints
IDX_complaints_student_status (student_id, status)
IDX_complaints_status (status)

-- Sessions
IDX_sessions_user_id (user_id)
IDX_sessions_last_activity (last_activity)
```

**Purpose:**
- Faster queries on frequently filtered fields
- Composite indexes for common WHERE clauses
- Improved JOIN performance

---

## Normalization Analysis

### Normal Form: 3NF (Third Normal Form)

**1NF (First Normal Form):**
- ✅ All columns contain atomic values
- ✅ No repeating groups
- ✅ Primary keys defined for all tables

**2NF (Second Normal Form):**
- ✅ All non-key attributes fully depend on primary key
- ✅ No partial dependencies

**3NF (Third Normal Form):**
- ✅ No transitive dependencies
- ✅ All non-key attributes depend only on primary key

**Examples:**
- Room price is in rooms table (depends on room, not student)
- Student details in users table (not repeated in allocations)
- Payment amount depends on payment record, not duplicated

---

## Data Flow Examples

### Example 1: Student Allocation

```
1. Admin creates allocation
   INSERT INTO allocations (student_id, room_id, join_date, status)
   VALUES (2, 5, '2026-01-15', 'active')

2. Trigger (trg_allocation_insert) fires automatically:
   - Counts active allocations in room 5
   - Updates rooms.current_occupancy
   - Updates rooms.status if full

3. Result:
   - Student 2 assigned to room 5
   - Room occupancy increased by 1
   - Room status may change to 'full'
```

### Example 2: Student Checkout

```
1. Admin marks allocation as completed
   UPDATE allocations 
   SET status = 'completed', leave_date = '2026-06-01'
   WHERE student_id = 2 AND status = 'active'

2. Trigger (trg_allocation_update) fires:
   - Recounts active allocations
   - Decreases current_occupancy
   - Changes status back to 'available'

3. Result:
   - Room becomes available
   - Space freed for new student
```

### Example 3: Bulk Payment Generation

```
1. Admin generates monthly payments
   INSERT INTO payments (student_id, amount, billing_month, status)
   SELECT a.student_id, r.price_per_month, '2026-02', 'pending'
   FROM allocations a
   JOIN rooms r ON a.room_id = r.id
   WHERE a.status = 'active'

2. Result:
   - Payment records created for all active students
   - Each charged their room's monthly rate
   - All marked as 'pending'
```

---

## Query Performance Tips

1. **Use the view for available rooms:**
   ```sql
   SELECT * FROM v_available_rooms 
   WHERE type = 'AC'
   ORDER BY price_per_month;
   ```

2. **Leverage indexes:**
   ```sql
   -- Good: Uses index on status
   SELECT * FROM allocations WHERE status = 'active';
   
   -- Bad: Full table scan
   SELECT * FROM allocations WHERE join_date > '2025-01-01';
   ```

3. **Join efficiently:**
   ```sql
   -- Good: Filtered join
   SELECT u.name, r.room_number
   FROM users u
   JOIN allocations a ON u.id = a.student_id AND a.status = 'active'
   JOIN rooms r ON a.room_id = r.id
   WHERE u.role = 'student';
   ```

4. **Use EXISTS for checks:**
   ```sql
   -- Good: Fast existence check
   IF EXISTS (SELECT 1 FROM allocations WHERE student_id = 2 AND status = 'active')
   
   -- Bad: Slower count
   IF (SELECT COUNT(*) FROM allocations WHERE student_id = 2 AND status = 'active') > 0
   ```

---

## Security Considerations

1. **Password Storage:**
   - Passwords stored as bcrypt hashes
   - Never stored in plain text
   - Laravel handles hashing automatically

2. **SQL Injection Prevention:**
   - Laravel uses parameterized queries
   - All user inputs sanitized
   - Eloquent ORM prevents injection

3. **Role-Based Access:**
   - Middleware checks user role
   - Admin and Student routes separated
   - Students can only access their own data

4. **Cascade Deletes:**
   - Automatic cleanup of related records
   - Maintains referential integrity
   - Prevents orphaned records

---

## Maintenance Procedures

### Daily Tasks
- Monitor open complaints
- Check pending payments
- Review new allocations

### Weekly Tasks
- Generate payment records for new month
- Review room occupancy rates
- Archive resolved complaints

### Monthly Tasks
- Generate payment reports
- Check for anomalies in occupancy
- Backup database

### Yearly Tasks
- Archive old records
- Review and optimize indexes
- Database maintenance and cleanup

---

## Backup Strategy

```sql
-- Full Backup (Weekly)
BACKUP DATABASE hostel_management
TO DISK = 'D:\Backups\Weekly\hostel_management_full.bak'
WITH COMPRESSION;

-- Differential Backup (Daily)
BACKUP DATABASE hostel_management
TO DISK = 'D:\Backups\Daily\hostel_management_diff.bak'
WITH DIFFERENTIAL, COMPRESSION;

-- Transaction Log Backup (Hourly)
BACKUP LOG hostel_management
TO DISK = 'D:\Backups\Hourly\hostel_management_log.trn'
WITH COMPRESSION;
```

---

## Troubleshooting

### Issue: Trigger Not Firing
**Solution:**
```sql
-- Check if trigger exists
SELECT * FROM sys.triggers WHERE name LIKE 'trg_allocation%';

-- Check if trigger is enabled
SELECT name, is_disabled FROM sys.triggers;

-- Enable trigger if disabled
ENABLE TRIGGER trg_allocation_insert ON allocations;
```

### Issue: Occupancy Mismatch
**Solution:**
```sql
-- Recalculate occupancy manually
UPDATE rooms
SET current_occupancy = (
    SELECT COUNT(*) FROM allocations 
    WHERE room_id = rooms.id AND status = 'active'
);
```

### Issue: Duplicate Payment Records
**Solution:**
```sql
-- Find duplicates
SELECT student_id, billing_month, COUNT(*)
FROM payments
GROUP BY student_id, billing_month
HAVING COUNT(*) > 1;

-- Remove duplicates (keep latest)
WITH CTE AS (
    SELECT *, ROW_NUMBER() OVER (
        PARTITION BY student_id, billing_month 
        ORDER BY created_at DESC
    ) as rn
    FROM payments
)
DELETE FROM CTE WHERE rn > 1;
```

---

## Contact & Support

For database-related issues:
1. Check SQL_OPERATIONS_GUIDE.md for query examples
2. Review trigger functionality
3. Verify constraint violations
4. Check indexes and performance

---

**Database Version:** 1.0
**Last Updated:** January 2026
**DBMS:** Microsoft SQL Server 2019+
