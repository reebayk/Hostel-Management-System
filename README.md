# 🏨 Hostel Management System

\<p align="left">
&#x20; \<img src="[https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge\&logo=laravel\&logoColor=white)" />
&#x20; \<img src="[https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" />
&#x20; \<img src="[https://img.shields.io/badge/Microsoft%20SQL%20Server-CC2927?style=for-the-badge&logo=microsoftsqlserver&logoColor=white](https://img.shields.io/badge/Microsoft%20SQL%20Server-CC2927?style=for-the-badge\&logo=microsoftsqlserver\&logoColor=white)" />
&#x20; \<img src="[https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white](https://img.shields.io/badge/Tailwind%20CSS-06B6D4?style=for-the-badge\&logo=tailwindcss\&logoColor=white)" />
&#x20; \<img src="[https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge\&logo=javascript\&logoColor=black)" />
&#x20; \<img src="[https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white](https://img.shields.io/badge/GitHub-181717?style=for-the-badge\&logo=github\&logoColor=white)" />
\</p>

A full-stack **Hostel Management System** built with **Laravel 11, Microsoft SQL Server, and Tailwind CSS**, designed to simplify hostel administration through centralized student management, room allocation, payment tracking, and complaint handling.

The project demonstrates practical database management concepts, including **database normalization, SQL Server triggers, views, relational constraints, and role-based authentication**.

---

## ✨ Features

### 👨‍💼 Admin Dashboard

- Overview of students, rooms, payments, and complaints.
- Manage student records.
- Add, update, and manage hostel rooms.
- Allocate rooms to students.
- Generate monthly invoices in bulk.
- Track and update payment records.
- Review and respond to student complaints.

### 🎓 Student Dashboard

- View personal dashboard and room details.
- Access payment history.
- Track payment status.
- Submit complaints.
- Monitor complaint status.

### ⚙️ Database Features

- Normalized relational database design.
- Automatic room occupancy tracking using SQL Server triggers.
- Database views for available room information.
- Foreign key relationships and cascade delete.
- Unique payment constraints.
- Positive pricing constraints.

### 🔐 Authentication & Access Control

- Separate Admin and Student dashboards.
- Role-based access through middleware.
- Restricted access to student-specific information.
- Dedicated authentication workflows.

### 📱 Responsive Interface

- Tailwind CSS-based interface.
- Clean and modern dashboard layouts.
- Responsive desktop, tablet, and mobile design.
- Interactive components using Alpine.js.

---

## 🧠 DBMS Concepts Demonstrated

| Concept                        | Implementation                        |
| ------------------------------ | ------------------------------------- |
| Database Normalization         | Structured relational tables          |
| SQL Triggers                   | Automatic room occupancy updates      |
| Database Views                 | `v_available_rooms`                   |
| Primary & Foreign Keys         | Relational integrity                  |
| Cascade Delete                 | Maintaining referential integrity     |
| Unique Constraints             | Preventing duplicate monthly payments |
| Check Constraints              | Ensuring positive room pricing        |
| Transactions & Data Management | Managing hostel operations            |

---

## 🏗️ System Architecture

The application follows a Laravel MVC architecture.

```text
                 +----------------------+
                 |      User Interface  |
                 |   Blade + Tailwind   |
                 +----------------------+
                            |
                            |
                 +----------------------+
                 |      Laravel 11      |
                 +----------------------+
                            |
             +--------------+--------------+
             |              |              |
       +-----------+  +-----------+  +-------------+
       |   Admin   |  |  Student  |  | Middleware  |
       | Controllers| |Controllers| |   & Auth    |
       +-----------+  +-----------+  +-------------+
             |              |
             +--------------+
                            |
                 +----------------------+
                 |     Eloquent ORM     |
                 +----------------------+
                            |
                 +----------------------+
                 | Microsoft SQL Server |
                 +----------------------+
                            |
          +-----------------+-----------------+
          |                 |                 |
     +----------+      +----------+      +----------+
     | Students |      |  Rooms   |      | Payments |
     +----------+      +----------+      +----------+
          |                 |
     +----------+      +----------+
     |Complaints|      |Allocations|
     +----------+      +----------+
```

---

## 🔄 SQL Server Triggers & Views

### Automatic Room Occupancy Tracking

SQL Server triggers automatically maintain room occupancy whenever room allocations change.

| Trigger                 | Purpose                                          |
| ----------------------- | ------------------------------------------------ |
| `trg_allocation_insert` | Updates occupancy after a new allocation         |
| `trg_allocation_update` | Updates occupancy when allocation status changes |
| `trg_allocation_delete` | Updates occupancy after allocation deletion      |

### Database View

`v_available_rooms` provides information about rooms with available capacity, allowing efficient room availability queries.

---

## 🛠️ Tech Stack

| Technology           | Purpose                          |
| -------------------- | -------------------------------- |
| Laravel 11           | Backend framework                |
| PHP 8.2+             | Backend programming              |
| Microsoft SQL Server | Relational database              |
| Tailwind CSS         | Styling and responsive UI        |
| Blade                | Server-side templating           |
| Alpine.js            | Frontend interactivity           |
| JavaScript           | Client-side functionality        |
| Vite                 | Frontend asset bundling          |
| Composer             | PHP dependency management        |
| NPM                  | JavaScript dependency management |

---

## 📂 Project Structure

```text
Hostel-Management-System/
│
├── app/
│   └── Http/
│       ├── Controllers/
│       │   ├── Admin/
│       │   ├── Student/
│       │   └── Auth/
│       └── Middleware/
│   └── Models/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── documentation/
├── Diagrams/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── student/
│       ├── auth/
│       └── layouts/
│
├── routes/
├── storage/
│
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── vite.config.js
├── tailwind.config.js
├── PROJECT_README.md
├── SETUP_GUIDE.md
└── README.md
```

---

## 🚀 Getting Started

Follow these steps to run the project locally.

### 1. Prerequisites

Make sure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- Microsoft SQL Server 2019 or higher
- PHP SQL Server drivers (`sqlsrv` and `pdo_sqlsrv`)

### 2. Clone the Repository

```bash
git clone https://github.com/reebayk/Hostel-Management-System.git

cd Hostel-Management-System
```

### 3. Install Dependencies

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

### 4. Configure Environment

Create your local `.env` configuration file using the project's environment template, if available.

Configure your database connection:

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=hostel_management
DB_USERNAME=sa
DB_PASSWORD=YourStrong@Passw0rd
```

Update the credentials according to your local SQL Server configuration.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create the Database

Create the database in SQL Server:

```sql
CREATE DATABASE hostel_management;
```

### 7. Run Migrations

```bash
php artisan migrate
```

This creates the application's database tables and runs the migration-defined database setup.

### 8. Seed Sample Data (Optional)

```bash
php artisan db:seed
```

The seeders provide sample records for testing the application.

**Default Login Credentials**

| Role    | Email                                                                                                      | Password |
| ------- | ---------------------------------------------------------------------------------------------------------- | -------- |
| Admin   | [admin@hostel.com](mailto\:admin@hostel.com)                                                               | password |
| Student | [student1@hostel.com](mailto\:student1@hostel.com) to [student10@hostel.com](mailto\:student10@hostel.com) | password |

### 9. Build Frontend Assets

For production:

```bash
npm run build
```

For development:

```bash
npm run dev
```

### 10. Start the Application

```bash
php artisan serve
```

Open your browser and visit:

```text
http://localhost:8000
```

---

## 📊 Database Schema

The system uses the following core relational tables:

| Table         | Description                                  |
| ------------- | -------------------------------------------- |
| `users`       | Stores user accounts and roles               |
| `rooms`       | Stores hostel room information               |
| `allocations` | Manages student room assignments             |
| `payments`    | Maintains payment records                    |
| `complaints`  | Stores student complaints and their statuses |

The database also implements SQL Server triggers, views, and relational constraints to maintain data consistency.

---

## 📸 Screenshots

Application screenshots will be added here.

\<!-- Add screenshots of the Admin Dashboard, Student Dashboard, Room Management, Payments, and Complaints. -->

---

## 📚 Documentation

Additional project documentation is available in the repository:

- `PROJECT_README.md`
- `SETUP_GUIDE.md`
- `documentation/`
- `Diagrams/`

---

## 🎓 Academic Project

Developed as part of the **Database Management Systems (DBMS)** course.

The project focuses on applying database design principles and integrating them into a functional web-based management application.

**Mohammad Ali Jinnah University**

---

## 👩‍💻 Developer

- **Muhammad Akmal**
- **Areeba Kalwar**
- **Sakina Murtaza**
- **Ammar Aamir**

---

⭐ If you find this project interesting, consider giving the repository a star!

