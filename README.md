# Hostel Management System

A professional Hostel Management System built with Laravel 11, MS SQL Server, and Tailwind CSS. This system implements core DBMS concepts including Normalization, SQL Server Triggers, and Views.

## Features

### Admin Features
- 📊 **Dashboard** - Overview of students, rooms, payments, and complaints
- 👥 **Student Management** - View and manage all student records
- 🏢 **Room Management** - Create, update, and manage hostel rooms
- 📝 **Room Allocation** - Assign students to rooms with automatic occupancy tracking
- 💰 **Payment Management** - Track payments, generate bulk invoices
- 📢 **Complaint Management** - View and respond to student complaints

### Student Features
- 🏠 **Dashboard** - View room details, payment history, and complaints
- 💳 **Payment History** - Track all payment records
- 📝 **Lodge Complaints** - Submit and track complaints

### Technical Highlights
- **SQL Server Triggers** - Automatic room occupancy updates
- **Database Views** - `v_available_rooms` for efficient querying
- **Normalized Database** - Properly structured relational database
- **Multi-Authentication** - Separate dashboards for Admin and Students
- **Responsive Design** - Works perfectly on desktop, tablet, and mobile

## Tech Stack

- **Backend:** Laravel 11 (PHP 8.2+)
- **Database:** Microsoft SQL Server (sqlsrv driver)
- **Frontend:** Tailwind CSS, Alpine.js, Blade Templates
- **Build Tool:** Vite
- **Icons:** Heroicons (SVG)

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- Microsoft SQL Server 2019 or higher
- SQL Server PHP drivers (sqlsrv)

## Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd Hostel-Management-System
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install NPM Dependencies

```bash
npm install
```

### 4. Configure Environment

Copy the `.env` file and configure your database settings:

```bash
cp .env .env.local
```

Update the following in your `.env`:

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=hostel_management
DB_USERNAME=sa
DB_PASSWORD=YourStrong@Passw0rd
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create Database

Create a new database in SQL Server:

```sql
CREATE DATABASE hostel_management;
```

### 7. Run Migrations

```bash
php artisan migrate
```

This will create all tables, triggers, and views.

### 8. Seed Database (Optional)

Populate the database with sample data:

```bash
php artisan db:seed
```

**Default Credentials:**
- **Admin:** admin@hostel.com / password
- **Students:** student1@hostel.com to student10@hostel.com / password

### 9. Build Frontend Assets

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 10. Start the Application

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Database Schema

### Tables

1. **users** - User accounts (admin/student)
2. **rooms** - Hostel room information
3. **allocations** - Student room assignments
4. **payments** - Payment records
5. **complaints** - Student complaints

### SQL Server Features

#### Triggers
- `trg_allocation_insert` - Updates room occupancy on allocation insert
- `trg_allocation_update` - Updates room occupancy on allocation status change
- `trg_allocation_delete` - Updates room occupancy on allocation delete

#### Views
- `v_available_rooms` - Shows only rooms with available capacity

#### Constraints
- Price per month must be positive
- Unique payment per student per month
- Foreign key relationships with cascade delete

## Usage Guide

### For Administrators

1. **Login** with admin credentials
2. **Add Rooms** - Navigate to Rooms → Add New Room
3. **View Students** - See all registered students
4. **Allocate Rooms** - Assign students to available rooms
5. **Generate Payments** - Bulk generate monthly payments for all active students
6. **Mark Payments** - Mark individual payments as paid with transaction IDs
7. **Manage Complaints** - View and update complaint statuses

### For Students

1. **Login** with student credentials
2. **View Dashboard** - See your room details and payment status
3. **Check Payments** - View payment history
4. **Lodge Complaints** - Submit new complaints with priority levels
5. **Track Complaints** - Monitor status of submitted complaints

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Student/        # Student controllers
│   │   │   └── Auth/           # Authentication controllers
│   │   └── Middleware/         # Custom middleware
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── resources/
│   ├── css/                    # Tailwind CSS
│   ├── js/                     # JavaScript & Alpine.js
│   └── views/                  # Blade templates
│       ├── admin/              # Admin views
│       ├── student/            # Student views
│       ├── auth/               # Authentication views
│       └── layouts/            # Layout templates
└── routes/
    └── web.php                 # Application routes
```

## Key Features Explained

### Automatic Room Occupancy Tracking

SQL Server triggers automatically update the `current_occupancy` and `status` fields in the rooms table whenever allocations are created, updated, or deleted.

### Multi-Role Authentication

The system uses middleware to separate admin and student access:
- Admins: Full system control
- Students: Limited to personal information and complaints

### Bulk Payment Generation

Admins can generate payment records for all students with active allocations for a specific month in one click.

### Responsive Design

The UI is built with Tailwind CSS and follows modern design principles:
- Clean, minimalist interface
- Professional color scheme (Slate-900, Indigo-600)
- Mobile-responsive layouts
- Smooth transitions and hover effects

## Screenshots

*(Add screenshots of your application here)*

## Contributing

This is an academic project. For improvements or suggestions, please create an issue or submit a pull request.

## License

This project is open-sourced for educational purposes.

## Support

For issues or questions:
1. Check the documentation
2. Review the code comments
3. Contact the development team

---

**Built with ❤️ for DBMS Course**
