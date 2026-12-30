# Database Schema Diagrams - Hostel Management System

## 1. Mermaid.js Entity Relationship Diagram

### Copy this code to Mermaid Live Editor (https://mermaid.live)

```mermaid
erDiagram
    USERS ||--o{ ALLOCATIONS : "has"
    USERS ||--o{ PAYMENTS : "makes"
    USERS ||--o{ COMPLAINTS : "submits"
    ROOMS ||--o{ ALLOCATIONS : "contains"
    
    USERS {
        bigint id PK
        nvarchar name
        nvarchar email UK "Unique"
        nvarchar password
        nvarchar role "admin/student"
        nvarchar phone
        nvarchar cnic
        nvarchar profile_photo
        nvarchar remember_token
        datetime2 created_at
        datetime2 updated_at
    }
    
    ROOMS {
        bigint id PK
        nvarchar room_number UK "Unique"
        nvarchar block_name
        nvarchar type "AC/Non-AC"
        int capacity
        int current_occupancy "Auto-updated"
        nvarchar status "available/full"
        decimal price_per_month "CHECK > 0"
        datetime2 created_at
        datetime2 updated_at
    }
    
    ALLOCATIONS {
        bigint id PK
        bigint student_id FK
        bigint room_id FK
        date join_date
        date leave_date
        nvarchar status "active/completed"
        datetime2 created_at
        datetime2 updated_at
    }
    
    PAYMENTS {
        bigint id PK
        bigint student_id FK
        decimal amount
        nvarchar billing_month "YYYY-MM"
        nvarchar status "pending/paid"
        nvarchar transaction_id
        date payment_date
        datetime2 created_at
        datetime2 updated_at
    }
    
    COMPLAINTS {
        bigint id PK
        bigint student_id FK
        nvarchar title
        nvarchar description
        nvarchar status "open/in-progress/resolved"
        nvarchar priority "low/medium/high"
        datetime2 created_at
        datetime2 updated_at
    }
```

---

## 2. Alternative Mermaid Diagram (with Cardinality)

```mermaid
erDiagram
    USERS {
        bigint id "Primary Key"
        string email "Unique Index"
        string role "ENUM: admin, student"
    }
    
    ROOMS {
        bigint id "Primary Key"
        string room_number "Unique"
        int current_occupancy "Auto-updated by Triggers"
        string status "Auto-updated"
    }
    
    ALLOCATIONS {
        bigint id "Primary Key"
        bigint student_id "Foreign Key"
        bigint room_id "Foreign Key"
        string status "ENUM: active, completed"
    }
    
    PAYMENTS {
        bigint id "Primary Key"
        bigint student_id "Foreign Key"
        string billing_month "Unique per student"
    }
    
    COMPLAINTS {
        bigint id "Primary Key"
        bigint student_id "Foreign Key"
        string priority "ENUM: low, medium, high"
    }
    
    USERS ||--o{ ALLOCATIONS : "1:N student_id"
    ROOMS ||--o{ ALLOCATIONS : "1:N room_id"
    USERS ||--o{ PAYMENTS : "1:N student_id"
    USERS ||--o{ COMPLAINTS : "1:N student_id"
```

---

## 3. DBML (Database Markup Language)

### Copy this to dbdiagram.io (https://dbdiagram.io)

```dbml
// Hostel Management System Database Schema
// Use https://dbdiagram.io to visualize

Project HostelManagementSystem {
  database_type: 'SQL Server'
  Note: 'Professional Hostel Management System with Laravel 11'
}

// ============================================
// TABLES
// ============================================

Table users {
  id bigint [pk, increment, note: 'Primary Key']
  name nvarchar(255) [not null, note: 'User full name']
  email nvarchar(255) [unique, not null, note: 'Login email']
  password nvarchar(255) [not null, note: 'Hashed password (bcrypt)']
  role nvarchar(20) [not null, default: 'student', note: 'ENUM: admin, student']
  phone nvarchar(20) [null, note: 'Contact number']
  cnic nvarchar(20) [null, note: 'National ID']
  profile_photo nvarchar(255) [null, note: 'Photo path']
  remember_token nvarchar(100) [null]
  created_at datetime2 [not null, default: `getdate()`]
  updated_at datetime2 [not null, default: `getdate()`]
  
  indexes {
    email [unique, name: 'idx_users_email']
    role [name: 'idx_users_role']
  }
  
  Note: 'System users (Admin and Students)'
}

Table rooms {
  id bigint [pk, increment, note: 'Primary Key']
  room_number nvarchar(20) [unique, not null, note: 'Unique room identifier']
  block_name nvarchar(50) [not null, note: 'Block/Building name']
  type nvarchar(20) [not null, default: 'Non-AC', note: 'ENUM: AC, Non-AC']
  capacity int [not null, default: 1, note: 'Maximum occupants']
  current_occupancy int [not null, default: 0, note: 'Auto-updated by triggers']
  status nvarchar(20) [not null, default: 'available', note: 'ENUM: available, full']
  price_per_month decimal(10,2) [not null, note: 'Monthly rent (CHECK > 0)']
  created_at datetime2 [not null, default: `getdate()`]
  updated_at datetime2 [not null, default: `getdate()`]
  
  indexes {
    room_number [unique, name: 'idx_rooms_number']
    status [name: 'idx_rooms_status']
    (block_name, type) [name: 'idx_rooms_block_type']
  }
  
  Note: 'Hostel rooms with automatic occupancy tracking'
}

Table allocations {
  id bigint [pk, increment, note: 'Primary Key']
  student_id bigint [not null, ref: > users.id, note: 'FK to users (CASCADE)']
  room_id bigint [not null, ref: > rooms.id, note: 'FK to rooms (CASCADE)']
  join_date date [not null, note: 'Allocation start date']
  leave_date date [null, note: 'Allocation end date (NULL if active)']
  status nvarchar(20) [not null, default: 'active', note: 'ENUM: active, completed']
  created_at datetime2 [not null, default: `getdate()`]
  updated_at datetime2 [not null, default: `getdate()`]
  
  indexes {
    (student_id, status) [name: 'idx_allocations_student_status']
    (room_id, status) [name: 'idx_allocations_room_status']
  }
  
  Note: 'Student room allocations - Triggers auto-update room occupancy'
}

Table payments {
  id bigint [pk, increment, note: 'Primary Key']
  student_id bigint [not null, ref: > users.id, note: 'FK to users (CASCADE)']
  amount decimal(10,2) [not null, note: 'Payment amount']
  billing_month nvarchar(20) [not null, note: 'Format: YYYY-MM']
  status nvarchar(20) [not null, default: 'pending', note: 'ENUM: pending, paid']
  transaction_id nvarchar(255) [null, note: 'Payment transaction reference']
  payment_date date [null, note: 'Date payment received']
  created_at datetime2 [not null, default: `getdate()`]
  updated_at datetime2 [not null, default: `getdate()`]
  
  indexes {
    (student_id, billing_month) [unique, name: 'idx_payments_unique']
    (status, billing_month) [name: 'idx_payments_status_month']
  }
  
  Note: 'Student payment records - One payment per student per month'
}

Table complaints {
  id bigint [pk, increment, note: 'Primary Key']
  student_id bigint [not null, ref: > users.id, note: 'FK to users (CASCADE)']
  title nvarchar(255) [not null, note: 'Complaint title']
  description nvarchar(max) [not null, note: 'Detailed description']
  status nvarchar(20) [not null, default: 'open', note: 'ENUM: open, in-progress, resolved']
  priority nvarchar(20) [not null, default: 'medium', note: 'ENUM: low, medium, high']
  created_at datetime2 [not null, default: `getdate()`]
  updated_at datetime2 [not null, default: `getdate()`]
  
  indexes {
    (student_id, status) [name: 'idx_complaints_student_status']
    status [name: 'idx_complaints_status']
    priority [name: 'idx_complaints_priority']
  }
  
  Note: 'Student complaints and issues'
}

// ============================================
// SUPPORTING TABLES
// ============================================

Table password_reset_tokens {
  email nvarchar(255) [pk, note: 'User email']
  token nvarchar(255) [not null]
  created_at datetime2 [null]
  
  Note: 'Password reset functionality'
}

Table sessions {
  id nvarchar(255) [pk, note: 'Session ID']
  user_id bigint [null, note: 'FK to users (no constraint)']
  ip_address nvarchar(45) [null]
  user_agent nvarchar(max) [null]
  payload nvarchar(max) [not null]
  last_activity int [not null]
  
  indexes {
    user_id [name: 'idx_sessions_user']
    last_activity [name: 'idx_sessions_activity']
  }
  
  Note: 'User session management'
}

// ============================================
// RELATIONSHIPS SUMMARY
// ============================================

// Ref: users.id < allocations.student_id [delete: cascade]
// Ref: rooms.id < allocations.room_id [delete: cascade]
// Ref: users.id < payments.student_id [delete: cascade]
// Ref: users.id < complaints.student_id [delete: cascade]

// ============================================
// DATABASE TRIGGERS (SQL Server)
// ============================================

// Note: These triggers automatically update room occupancy
// 
// 1. trg_allocation_insert
//    - Fires: AFTER INSERT on allocations
//    - Action: Updates rooms.current_occupancy and status
//
// 2. trg_allocation_update
//    - Fires: AFTER UPDATE on allocations
//    - Action: Updates rooms.current_occupancy and status
//
// 3. trg_allocation_delete
//    - Fires: AFTER DELETE on allocations
//    - Action: Updates rooms.current_occupancy and status

// ============================================
// DATABASE VIEWS
// ============================================

// View: v_available_rooms
// Purpose: Shows only rooms with available capacity
// Query: SELECT * FROM rooms WHERE current_occupancy < capacity

// ============================================
// CONSTRAINTS
// ============================================

// CHECK Constraints:
// - rooms.price_per_month > 0
// - rooms.current_occupancy >= 0 AND current_occupancy <= capacity
// - ENUM constraints on role, status, type, priority fields

// UNIQUE Constraints:
// - users.email
// - rooms.room_number
// - payments (student_id, billing_month)

// FOREIGN KEY Constraints:
// - All foreign keys use ON DELETE CASCADE
```

---

## 4. Simplified Mermaid (For Presentations)

```mermaid
graph TB
    subgraph "User Management"
        U[USERS<br/>Admin & Students]
    end
    
    subgraph "Room Management"
        R[ROOMS<br/>40 Rooms<br/>4 Blocks]
        V[VIEW: v_available_rooms<br/>Optimized Query]
    end
    
    subgraph "Core Operations"
        A[ALLOCATIONS<br/>Room Assignments]
        P[PAYMENTS<br/>Monthly Billing]
        C[COMPLAINTS<br/>Issue Tracking]
    end
    
    subgraph "Automation"
        T1[Trigger: INSERT<br/>Update Occupancy]
        T2[Trigger: UPDATE<br/>Update Occupancy]
        T3[Trigger: DELETE<br/>Update Occupancy]
    end
    
    U -->|1:N| A
    U -->|1:N| P
    U -->|1:N| C
    R -->|1:N| A
    R -.->|Real-time| V
    A -.->|Fires| T1
    A -.->|Fires| T2
    A -.->|Fires| T3
    T1 -.->|Updates| R
    T2 -.->|Updates| R
    T3 -.->|Updates| R
    
    style U fill:#4f46e5,stroke:#312e81,color:#fff
    style R fill:#059669,stroke:#065f46,color:#fff
    style A fill:#dc2626,stroke:#991b1b,color:#fff
    style V fill:#eab308,stroke:#a16207,color:#000
    style T1 fill:#8b5cf6,stroke:#6d28d9,color:#fff
    style T2 fill:#8b5cf6,stroke:#6d28d9,color:#fff
    style T3 fill:#8b5cf6,stroke:#6d28d9,color:#fff
```

---

## 5. Database Flow Diagram

```mermaid
flowchart LR
    A[Admin Login] --> B{Role Check}
    B -->|Admin| C[Admin Dashboard]
    B -->|Student| D[Student Dashboard]
    
    C --> E[Manage Students]
    C --> F[Manage Rooms]
    C --> G[Room Allocation]
    C --> H[Process Payments]
    C --> I[Handle Complaints]
    
    G --> J{Room Available?}
    J -->|Yes| K[Create Allocation]
    J -->|No| L[Show Error]
    
    K --> M[Trigger Fires]
    M --> N[Update Room Occupancy]
    N --> O{Full?}
    O -->|Yes| P[Status = Full]
    O -->|No| Q[Status = Available]
    
    D --> R[View Room Info]
    D --> S[Check Payments]
    D --> T[Lodge Complaint]
    
    style A fill:#3b82f6
    style M fill:#ef4444
    style N fill:#ef4444
    style P fill:#22c55e
    style Q fill:#22c55e
```

---

## 6. Normalization Diagram

```mermaid
graph TD
    A[Raw Data] --> B[1NF: Atomic Values]
    B --> C[2NF: No Partial Dependencies]
    C --> D[3NF: No Transitive Dependencies]
    
    D --> E[USERS<br/>User details only]
    D --> F[ROOMS<br/>Room details only]
    D --> G[ALLOCATIONS<br/>Assignment records]
    D --> H[PAYMENTS<br/>Financial records]
    D --> I[COMPLAINTS<br/>Issue records]
    
    style A fill:#ef4444
    style B fill:#f59e0b
    style C fill:#eab308
    style D fill:#22c55e
    style E fill:#3b82f6
    style F fill:#3b82f6
    style G fill:#3b82f6
    style H fill:#3b82f6
    style I fill:#3b82f6
```

---

## Usage Instructions

### For Mermaid Diagrams:
1. Copy the code block
2. Go to https://mermaid.live
3. Paste and view/export as PNG/SVG

### For DBML:
1. Copy the DBML code
2. Go to https://dbdiagram.io
3. Paste in the editor
4. Export as PNG/PDF for presentations

### For PowerPoint:
- Export diagrams as high-resolution images
- Use the simplified versions for overview slides
- Use detailed versions for technical slides

---

## Diagram Features

### Mermaid ERD Shows:
✅ All 5 main tables
✅ Primary Keys (PK)
✅ Foreign Keys (FK)
✅ Unique constraints (UK)
✅ Data types
✅ Relationships (1:N)
✅ Auto-updated fields

### DBML Shows:
✅ Complete schema
✅ All constraints
✅ Indexes
✅ Notes and descriptions
✅ Trigger information
✅ View definitions
✅ Foreign key cascades

### Flow Diagrams Show:
✅ User interactions
✅ Trigger automation
✅ Decision points
✅ Data flow
✅ Normalization process

---

## Color Coding Guide

**Mermaid Colors:**
- 🔵 Blue: User tables
- 🟢 Green: Room/Resource tables
- 🔴 Red: Transaction tables
- 🟡 Yellow: Views
- 🟣 Purple: Triggers/Automation

**Use these diagrams in your presentation for maximum impact!**
