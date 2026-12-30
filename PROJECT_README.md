# 🏠 Hostel Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![SQL Server](https://img.shields.io/badge/SQL%20Server-2019+-CC2927?style=for-the-badge&logo=microsoft-sql-server&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)

**A Professional Database Management System for Hostel Operations**

[Features](#-features) • [Installation](#-installation) • [Database](#-database-architecture) • [Demo](#-demo) • [Documentation](#-documentation)

</div>

---

## 📖 Table of Contents

- [Overview](#-overview)
- [Key Features](#-key-features)
- [Technology Stack](#-technology-stack)
- [Database Architecture](#-database-architecture)
- [Installation Guide](#-installation-guide)
- [Usage](#-usage)
- [DBMS Concepts](#-dbms-concepts-implemented)
- [Screenshots](#-screenshots)
- [Project Structure](#-project-structure)
- [API Documentation](#-api-documentation)
- [Contributing](#-contributing)
- [License](#-license)
- [Contact](#-contact)

---

## 🎯 Overview

The **Hostel Management System** is a comprehensive web-based application designed to streamline and automate hostel operations. Built with modern web technologies and implementing core database management concepts, this system provides an efficient solution for managing students, rooms, allocations, payments, and complaints.

### Problem Statement

Traditional hostel management faces several challenges:
- Manual room allocation processes prone to errors
- Difficulty tracking room occupancy in real-time
- No centralized system for payment monitoring
- Complaints often lost or delayed
- Lack of transparency for students

### Our Solution

A fully automated, database-driven system that:
- ✅ Automates room allocation and occupancy tracking
- ✅ Provides real-time room availability information
- ✅ Streamlines payment collection and tracking
- ✅ Offers transparent complaint management
- ✅ Ensures data integrity through database constraints and triggers

---

## ✨ Key Features

### 👨‍💼 Admin Features

<details>
<summary><b>Student Management</b></summary>

- View all registered students
- Access detailed student profiles
- Track room allocation history
- Monitor payment records
- View student complaints
- Search and filter functionality
</details>

<details>
<summary><b>Room Management</b></summary>

- Create, edit, and delete rooms
- Track room occupancy automatically
- View available rooms (via optimized database view)
- Filter by block, type (AC/Non-AC), and status
- Automatic status updates (available/full)
- Capacity management with constraints
</details>

<details>
<summary><b>Allocation Management</b></summary>

- Assign students to rooms with validation
- Prevent double allocation (one student, one active room)
- Automatic occupancy updates via SQL triggers
- Complete allocations when students leave
- View allocation history
- Real-time room availability checking
</details>

<details>
<summary><b>Payment Management</b></summary>

- Generate individual payment records
- Bulk payment generation for all active students
- Mark payments as paid with transaction IDs
- Filter by status (pending/paid) and month
- Track payment history
- Prevent duplicate monthly payments (database constraint)
</details>

<details>
<summary><b>Complaint Management</b></summary>

- View all complaints with priority levels
- Filter by status and priority
- Update complaint status (open → in-progress → resolved)
- Track resolution time
- View student contact information
</details>

### 👨‍🎓 Student Features

<details>
<summary><b>Dashboard</b></summary>

- View personal room details
- Check current room allocation
- See monthly rent and room amenities
- Track roommates (if shared room)
- View personal statistics
</details>

<details>
<summary><b>Payment Tracking</b></summary>

- View payment history
- Check pending payments
- See total amount paid
- View payment dates and transaction IDs
- Filter by billing month
</details>

<details>
<summary><b>Complaint System</b></summary>

- Lodge new complaints
- Set priority levels (low/medium/high)
- Track complaint status
- View complaint history
- Delete own complaints (if not yet processed)
</details>

---

## 🛠 Technology Stack

### Backend
- **Framework:** Laravel 11.x
- **Language:** PHP 8.2+
- **Authentication:** Laravel Breeze (Multi-auth)
- **ORM:** Eloquent
- **Validation:** Form Requests

### Frontend
- **CSS Framework:** Tailwind CSS 3.4
- **JavaScript:** Alpine.js 3.x
- **Template Engine:** Blade
- **Icons:** Heroicons (SVG)
- **Build Tool:** Vite

### Database
- **DBMS:** Microsoft SQL Server 2019+
- **Driver:** sqlsrv / pdo_sqlsrv
- **Features:** Triggers, Views, Constraints, Indexes

### Development Tools
- **Dependency Management:** Composer, NPM
- **Version Control:** Git
- **IDE:** VS Code / PhpStorm

---

## 🗄 Database Architecture

### Entity Relationship Diagram

```
┌──────────────┐       ┌──────────────┐       ┌──────────────┐
│    USERS     │       │     ROOMS    │       │  ALLOCATIONS │
├──────────────┤       ├──────────────┤       ├──────────────┤
│ PK id        │       │ PK id        │       │ PK id        │
│    name      │       │  room_number │       │ FK student_id│
│    email (U) │       │  block_name  │       │ FK room_id   │
│    password  │       │  type        │       │  join_date   │
│    role      │◄──┐   │  capacity    │◄──┐   │  leave_date  │
│    phone     │   │   │  occupancy★  │   │   │  status      │
│    cnic      │   │   │  status★     │   │   └──────────────┘
└──────────────┘   │   │  price       │   │          │
                   │   └──────────────┘   │          │
                   │          │            │          │
        ┌──────────┴──┐       │       ┌────┴──────────┘
        │             │       │       │
┌──────▼─────────┐   │   ┌───▼───────▼────────┐
│   PAYMENTS     │   │   │     COMPLAINTS      │
├────────────────┤   │   ├─────────────────────┤
│ PK id          │   │   │ PK id               │
│ FK student_id  │───┘   │ FK student_id       │
│    amount      │       │    title            │
│    billing_mon │       │    description      │
│    status      │       │    status           │
│    trans_id    │       │    priority         │
└────────────────┘       └─────────────────────┘

★ Auto-updated by triggers
```

### Database Tables

| Table | Purpose | Key Features |
|-------|---------|-------------|
| **users** | User accounts (Admin & Students) | Role-based access, unique email |
| **rooms** | Room inventory | Auto-updated occupancy, CHECK constraints |
| **allocations** | Room assignments | Triggers update occupancy, prevents duplicates |
| **payments** | Payment records | Unique per student per month |
| **complaints** | Issue tracking | Priority levels, status workflow |

### Normalization

The database is designed following **Third Normal Form (3NF)**:

- ✅ **1NF:** All columns contain atomic values
- ✅ **2NF:** No partial dependencies (all non-key attributes depend on entire primary key)
- ✅ **3NF:** No transitive dependencies (no non-key attribute depends on another non-key attribute)

**Example:**
- Room price is stored in `rooms` table (depends on room, not student)
- Student details in `users` table (not duplicated in allocations)
- Payment amount is independent (not derived from other tables)

---

## 🚀 Installation Guide

### Prerequisites

Before you begin, ensure you have:

- ✅ PHP 8.2 or higher
- ✅ Composer 2.x
- ✅ Node.js 18+ and NPM
- ✅ Microsoft SQL Server 2019+
- ✅ SQL Server PHP drivers (sqlsrv)

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/hostel-management-system.git
cd hostel-management-system
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Configure Environment

```bash
# Copy environment file
cp .env .env.local

# Generate application key
php artisan key:generate
```

Edit `.env` and configure database:

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=hostel_management
DB_USERNAME=sa
DB_PASSWORD=YourStrong@Passw0rd
```

### Step 5: Database Setup

#### Option A: Using Laravel Migrations (Recommended)

```bash
# Create database in SQL Server first
# Then run migrations
php artisan migrate

# Seed with sample data (optional)
php artisan db:seed
```

#### Option B: Using SQL Script

```bash
# Run the complete SQL script
sqlcmd -S localhost -U sa -P YourPassword -i database/hostel_management_complete.sql
```

### Step 6: Build Frontend Assets

```bash
# For development
npm run dev

# For production
npm run build
```

### Step 7: Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

### Default Login Credentials

**Admin Account:**
- Email: `admin@hostel.com`
- Password: `password`

**Student Accounts:**
- Email: `student1@hostel.com` to `student10@hostel.com`
- Password: `password`

---

## 💻 Usage

### Admin Workflow

1. **Login** as admin
2. **Add Rooms** - Navigate to Rooms → Create New Room
3. **View Students** - Check all registered students
4. **Allocate Rooms** - Assign students to available rooms
   - System validates room availability
   - Triggers automatically update occupancy
5. **Generate Payments** - Create monthly payment records
   - Bulk generate for all active students
   - Or create individual payments
6. **Mark Payments as Paid** - Update payment status with transaction ID
7. **Manage Complaints** - Review and update complaint status

### Student Workflow

1. **Login** with student credentials
2. **View Dashboard** - See room details and statistics
3. **Check Payments** - Review payment history and pending bills
4. **Lodge Complaint** - Submit issues with priority level
5. **Track Complaints** - Monitor status of submitted complaints

### Common Operations

#### Allocating a Room

```php
// Admin creates allocation
POST /admin/allocations
{
    "student_id": 2,
    "room_id": 5,
    "join_date": "2026-01-15"
}

// System automatically:
// 1. Validates room availability
// 2. Creates allocation record
// 3. Triggers update room occupancy
// 4. Changes room status if full
```

#### Generating Monthly Payments

```php
// Admin generates bulk payments
POST /admin/payments/generate-bulk
{
    "billing_month": "2026-02"
}

// System:
// 1. Finds all active allocations
// 2. Gets room prices
// 3. Creates payment records
// 4. Skips existing payments (constraint prevents duplicates)
```

---

## 🎓 DBMS Concepts Implemented

### 1. Normalization (3NF)

**Implementation:**
- Each table represents a single entity
- No repeating groups or arrays
- All non-key attributes depend only on primary key
- No transitive dependencies

**Benefits:**
- Eliminates data redundancy
- Ensures data consistency
- Simplifies database maintenance

### 2. SQL Server Triggers

**Automatic Room Occupancy Management:**

```sql
CREATE TRIGGER trg_allocation_insert
ON allocations
AFTER INSERT
AS BEGIN
    UPDATE rooms
    SET current_occupancy = (
        SELECT COUNT(*) FROM allocations 
        WHERE room_id = rooms.id AND status = 'active'
    ),
    status = CASE 
        WHEN COUNT(*) >= capacity THEN 'full' 
        ELSE 'available' 
    END
    WHERE id IN (SELECT room_id FROM inserted);
END
```

**Three Triggers:**
1. `trg_allocation_insert` - Fires on new allocation
2. `trg_allocation_update` - Fires on status change
3. `trg_allocation_delete` - Fires on allocation deletion

**Benefits:**
- Real-time data synchronization
- No manual occupancy tracking needed
- Guaranteed data consistency
- Reduced application logic

### 3. Database Views

**Optimized Available Rooms Query:**

```sql
CREATE VIEW v_available_rooms AS
SELECT id, room_number, block_name, type,
       capacity, current_occupancy, status,
       price_per_month,
       (capacity - current_occupancy) as available_slots
FROM rooms
WHERE current_occupancy < capacity;
```

**Benefits:**
- Faster queries (pre-filtered)
- Simplified code
- Consistent data presentation
- Security (hides complexity)

### 4. Constraints

**CHECK Constraints:**
```sql
-- Positive pricing
CONSTRAINT CHK_rooms_price CHECK (price_per_month > 0)

-- Valid occupancy
CONSTRAINT CHK_rooms_occupancy CHECK (
    current_occupancy >= 0 AND current_occupancy <= capacity
)
```

**UNIQUE Constraints:**
```sql
-- One email per user
CONSTRAINT UQ_users_email UNIQUE (email)

-- Unique room numbers
CONSTRAINT UQ_rooms_number UNIQUE (room_number)

-- One payment per student per month
CONSTRAINT UQ_payment_month UNIQUE (student_id, billing_month)
```

**FOREIGN KEY Constraints:**
```sql
-- Cascade deletes maintain integrity
CONSTRAINT FK_allocations_student 
    FOREIGN KEY (student_id) REFERENCES users(id) 
    ON DELETE CASCADE
```

### 5. Indexes

**Performance Optimization:**
```sql
-- Composite index for common queries
CREATE INDEX IDX_allocations_student_status 
ON allocations(student_id, status);

-- Filter index for payments
CREATE INDEX IDX_payments_status_month 
ON payments(status, billing_month);
```

**Benefits:**
- Faster SELECT queries
- Improved JOIN performance
- Optimized WHERE clauses

---

## 📸 Screenshots

### Admin Dashboard
![Admin Dashboard](docs/screenshots/admin-dashboard.png)
*Overview of hostel statistics and quick actions*

### Room Management
![Room Management](docs/screenshots/room-management.png)
*Grid view of all rooms with status and occupancy*

### Room Allocation
![Allocation Form](docs/screenshots/allocation-form.png)
*Smart allocation form with availability validation*

### Payment Management
![Payment Table](docs/screenshots/payments.png)
*Payment tracking with bulk generation feature*

### Student Dashboard
![Student Dashboard](docs/screenshots/student-dashboard.png)
*Student view with room details and payment history*

### Complaint Management
![Complaints](docs/screenshots/complaints.png)
*Complaint tracking with priority and status*

---

## 📁 Project Structure

```
hostel-management-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Student/        # Student controllers
│   │   │   └── Auth/           # Authentication
│   │   ├── Middleware/         # Custom middleware
│   │   └── Requests/           # Form validation
│   └── Models/                 # Eloquent models
│       ├── User.php
│       ├── Room.php
│       ├── Allocation.php
│       ├── Payment.php
│       └── Complaint.php
├── database/
│   ├── migrations/             # Database migrations
│   │   ├── *_create_users_table.php
│   │   ├── *_create_rooms_table.php
│   │   ├── *_create_allocations_table.php
│   │   ├── *_create_payments_table.php
│   │   ├── *_create_complaints_table.php
│   │   ├── *_create_room_occupancy_trigger.php
│   │   └── *_create_available_rooms_view.php
│   ├── seeders/                # Data seeders
│   ├── hostel_management_complete.sql
│   └── hostel_management_schema_only.sql
├── resources/
│   ├── views/                  # Blade templates
│   │   ├── admin/             # Admin views
│   │   ├── student/           # Student views
│   │   ├── auth/              # Auth views
│   │   └── layouts/           # Layout templates
│   ├── css/
│   │   └── app.css            # Tailwind CSS
│   └── js/
│       └── app.js             # Alpine.js
├── routes/
│   ├── web.php                # Application routes
│   ├── auth.php               # Auth routes
│   └── console.php            # Console routes
├── config/
│   ├── database.php           # DB configuration
│   └── app.php                # App configuration
├── documentation/              # Project documentation
│   ├── DATABASE_SCHEMA_DIAGRAMS.md
│   ├── PRESENTATION_OUTLINE.md
│   └── SQL_OPERATIONS_GUIDE.md
├── .env                       # Environment variables
├── composer.json              # PHP dependencies
├── package.json               # Node dependencies
├── tailwind.config.js         # Tailwind configuration
└── vite.config.js             # Vite configuration
```

---

## 📚 API Documentation

### Admin Routes

```
GET    /admin/dashboard              # Admin dashboard
GET    /admin/students               # List all students
GET    /admin/students/{id}          # Student details
GET    /admin/rooms                  # List all rooms
POST   /admin/rooms                  # Create room
GET    /admin/rooms/{id}/edit        # Edit room
PUT    /admin/rooms/{id}             # Update room
DELETE /admin/rooms/{id}             # Delete room
GET    /admin/allocations            # List allocations
POST   /admin/allocations            # Create allocation
POST   /admin/allocations/{id}/complete  # Complete allocation
GET    /admin/payments               # List payments
POST   /admin/payments               # Create payment
POST   /admin/payments/generate-bulk # Bulk generate
POST   /admin/payments/{id}/mark-paid    # Mark as paid
GET    /admin/complaints             # List complaints
PATCH  /admin/complaints/{id}/status # Update status
```

### Student Routes

```
GET    /student/dashboard            # Student dashboard
GET    /student/complaints           # List complaints
POST   /student/complaints           # Create complaint
GET    /student/complaints/{id}      # View complaint
DELETE /student/complaints/{id}      # Delete complaint
```

### Authentication Routes

```
GET    /login                        # Login page
POST   /login                        # Process login
GET    /register                     # Registration page
POST   /register                     # Process registration
POST   /logout                       # Logout
```

---

## 🧪 Testing

### Run Tests

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter AllocationsTest

# Run with coverage
php artisan test --coverage
```

### Database Testing

```bash
# Refresh database with seeder
php artisan migrate:fresh --seed

# Test triggers
php artisan tinker
>>> $allocation = Allocation::create([...])
>>> $room = Room::find($allocation->room_id);
>>> $room->current_occupancy; // Should be updated
```

---

## 🔧 Configuration

### Database Connection

Edit `config/database.php`:

```php
'sqlsrv' => [
    'driver' => 'sqlsrv',
    'host' => env('DB_HOST', 'localhost'),
    'port' => env('DB_PORT', '1433'),
    'database' => env('DB_DATABASE', 'hostel_management'),
    'username' => env('DB_USERNAME', 'sa'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8',
],
```

### Tailwind Configuration

Edit `tailwind.config.js`:

```javascript
theme: {
    extend: {
        colors: {
            primary: {...},
            secondary: {...},
        },
    },
},
```

---

## 🐛 Troubleshooting

### Common Issues

**Issue:** SQL Server connection fails
```bash
# Solution: Check if SQL Server is running
# Enable TCP/IP in SQL Server Configuration Manager
# Verify firewall allows port 1433
```

**Issue:** Triggers not working
```bash
# Check if triggers exist
SELECT * FROM sys.triggers;

# Re-run migration
php artisan migrate:fresh
```

**Issue:** Assets not loading
```bash
# Clear cache and rebuild
npm run build
php artisan optimize:clear
```

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 coding standard
- Write meaningful commit messages
- Add comments for complex logic
- Update documentation

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).

---

## 👨‍💻 Author

**[Your Name]**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com
- LinkedIn: [Your LinkedIn](https://linkedin.com/in/yourprofile)

---

## 🙏 Acknowledgments

- Laravel Framework Team
- Tailwind CSS Team
- Microsoft SQL Server Documentation
- Open Source Community

---

## 📞 Support

For support, email your.email@example.com or open an issue on GitHub.

---

## 🗺 Roadmap

- [ ] SMS/Email notifications
- [ ] Mobile application (React Native)
- [ ] Advanced analytics dashboard
- [ ] Two-factor authentication
- [ ] API endpoints for third-party integration
- [ ] Automated backup system
- [ ] Mess/Cafeteria management module

---

<div align="center">

**⭐ Star this repo if you find it helpful!**

Made with ❤️ for DBMS Course

</div>
