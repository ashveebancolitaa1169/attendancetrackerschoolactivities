Checkin - Ashvee Attendance System (basic)
------------------------------------------

1) Import the SQL:
   - Open phpMyAdmin or MySQL CLI and import 'create_database.sql' to create the database and tables.

2) Create the default admin (one-time):
   - Place this project in XAMPP's htdocs (or your web root).
   - Visit http://localhost/checkin_project/setup_admin.php in your browser.
   - It will create the admin username 'admin' with password 'admin123' (securely hashed).
   - After creation, delete or secure setup_admin.php.

3) Run:
   - Open http://localhost/checkin_project/login.php to log in.
   - Students can sign up using the Signup link.

Notes:
- Passwords are stored hashed using PHP password_hash().
- Attendance_records table stores per-date attendance if admin uses it.
- Admin can view all students, filter by grade, mark attendance for a date, enter grades, edit/delete students.
