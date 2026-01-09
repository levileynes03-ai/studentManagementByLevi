# Student Management System

A simple PHP + MySQL app for managing students, courses, enrollments, and grades.
## Features
- ✅ Auto-create database and schema on first run
- ✅ CRUD operations for students, courses, enrollments, and grades
- ✅ Input validation with clear error messages
- ✅ Automatic backup before clearing data
- ✅ Restore data from SQL backup files
- ✅ Health check endpoint
- ✅ Sample data seeder
- ✅ Error logging to file


## Prerequisites
- XAMPP (Apache + MySQL) on Windows
- PHP 8+ (bundled with XAMPP)

## Setup
1. Place this folder under `C:\xampp\htdocs\student-database` (already present).
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Database is created automatically on first run - just open the app!

## Configuration
- Default MySQL credentials on XAMPP are used in `db.php`:
  - host: `localhost`
  - user: `root`
  - password: (empty)
  - database: `student_management`

If you changed MySQL credentials, update them in `db.php`.

## Run
- Open the app at: http://localhost/student-database/
- Test features at: http://localhost/student-database/test.html
- Add sample data: http://localhost/student-database/seed.php
- Check health: http://localhost/student-database/status.php

## Endpoints
- `students.php` (GET/POST)
- `courses.php` (GET/POST)
- `enrollments.php` (GET/POST)
- `grades.php` (GET/POST)
- `backup.php` (GET) - Download SQL backup
- `clear.php` (POST) - Clear all data with auto-backup
- `restore.php` (POST) - Upload and restore from backup
- `status.php` (GET) - Health check
- `seed.php` (GET) - Load sample data
- `install.php` (GET) - Manual DB creation trigger

## Notes
- Allowed grades: A+, A, A-, B+, B, B-, C+, C, C-, D+, D, F
- Auto-backups saved to `/backups/` folder
- Errors logged to `db_error.log`
- Duplicate emails/course codes prevented by DB constraints
