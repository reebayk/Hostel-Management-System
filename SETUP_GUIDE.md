# Quick Setup Guide for Hostel Management System

## Prerequisites Checklist

Before starting, ensure you have:

- [ ] PHP 8.2 or higher installed
- [ ] Composer installed
- [ ] Node.js (v18+) and NPM installed
- [ ] Microsoft SQL Server 2019+ running
- [ ] SQL Server PHP drivers (pdo_sqlsrv, sqlsrv) installed

## SQL Server Driver Installation

### For Windows:
1. Download drivers from: https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server
2. Extract and copy `.dll` files to your PHP `ext` directory
3. Add to `php.ini`:
   ```ini
   extension=php_sqlsrv.dll
   extension=php_pdo_sqlsrv.dll
   ```
4. Restart your web server

### For Linux (Ubuntu/Debian):
```bash
sudo pecl install sqlsrv
sudo pecl install pdo_sqlsrv
```

Add to `php.ini`:
```ini
extension=sqlsrv.so
extension=pdo_sqlsrv.so
```

## Step-by-Step Setup

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 2. Environment Configuration

Create `.env` from the template:
```bash
# On Windows
copy .env .env.local

# On Linux/Mac
cp .env .env.local
```

Edit `.env` and configure:
```env
APP_NAME="Hostel Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=hostel_management
DB_USERNAME=sa
DB_PASSWORD=YourStrong@Passw0rd
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Database Setup

#### Create Database in SQL Server:

Open SQL Server Management Studio or use command line:

```sql
CREATE DATABASE hostel_management;
GO
```

#### Run Migrations:

```bash
php artisan migrate
```

This creates:
- All necessary tables
- SQL Server triggers for automatic room occupancy
- Database view (v_available_rooms)
- All constraints and relationships

### 5. Seed Sample Data (Optional)

```bash
php artisan db:seed
```

This creates:
- 1 Admin account
- 10 Student accounts  
- 40 Rooms across 4 blocks
- Sample allocations
- Payment records
- Sample complaints

**Login Credentials:**
- Admin: `admin@hostel.com` / `password`
- Students: `student1@hostel.com` to `student10@hostel.com` / `password`

### 6. Build Frontend Assets

For production:
```bash
npm run build
```

For development (with hot reload):
```bash
npm run dev
```

### 7. Start the Application

```bash
php artisan serve
```

Visit: http://localhost:8000

## Verify Installation

### Check Database Connection
```bash
php artisan migrate:status
```

### Check if triggers exist:
```sql
SELECT name FROM sys.triggers WHERE type = 'TR';
```

Should show:
- trg_allocation_insert
- trg_allocation_update
- trg_allocation_delete

### Check if view exists:
```sql
SELECT * FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_NAME = 'v_available_rooms';
```

## Common Issues & Solutions

### Issue: "Could not find driver"
**Solution:** SQL Server PHP drivers not installed. Follow driver installation steps above.

### Issue: "Connection timeout"
**Solution:** 
1. Ensure SQL Server is running
2. Check if TCP/IP is enabled in SQL Server Configuration Manager
3. Verify firewall allows port 1433

### Issue: "Login failed for user"
**Solution:**
1. Check SQL Server authentication mode (should be "SQL Server and Windows Authentication")
2. Verify username and password in `.env`
3. Ensure SQL Server account has proper permissions

### Issue: "Migration failed"
**Solution:**
1. Drop the database and recreate it
2. Ensure your SQL Server version supports the features used (2019+)
3. Check SQL Server error logs

### Issue: Assets not loading
**Solution:**
```bash
npm run build
php artisan optimize:clear
```

## Testing the Application

### 1. Test Admin Login
- Go to: http://localhost:8000/login
- Email: admin@hostel.com
- Password: password
- You should see the admin dashboard with statistics

### 2. Test Room Creation
- Navigate to Rooms → Add New Room
- Fill in the form and submit
- Verify room appears in rooms list

### 3. Test Room Allocation
- Go to Allocations → Allocate Room
- Select a student and room
- Submit and verify occupancy updates automatically

### 4. Test Student Login
- Logout and login as: student1@hostel.com / password
- You should see the student dashboard with room info

### 5. Test Complaint System
- As student, go to Complaints → Lodge New Complaint
- Submit a complaint
- Login as admin and verify complaint appears

## Database Schema Reference

### Core Tables:
- **users** - All system users (admin/student)
- **rooms** - Hostel rooms with capacity and pricing
- **allocations** - Student-room assignments
- **payments** - Payment tracking
- **complaints** - Student complaints

### Automatic Features:
- Room occupancy updates automatically via triggers
- Room status changes from 'available' to 'full' automatically
- Cascading deletes maintain data integrity

## Development Tips

### Clear Cache:
```bash
php artisan optimize:clear
```

### Watch for file changes (Tailwind):
```bash
npm run dev
```

### Database reset:
```bash
php artisan migrate:fresh --seed
```

### Generate new migration:
```bash
php artisan make:migration create_table_name
```

### Generate new controller:
```bash
php artisan make:controller ControllerName
```

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate production key: `php artisan key:generate --force`
4. Build assets: `npm run build`
5. Optimize: `php artisan optimize`
6. Set proper file permissions on `storage` and `bootstrap/cache`

## Support

For issues or questions:
1. Check this guide
2. Review README.md
3. Examine code comments
4. Check Laravel documentation: https://laravel.com/docs

---

**Happy Coding! 🚀**
