-- attendancedb schema for checkin system
CREATE DATABASE IF NOT EXISTS attendancedb;
USE attendancedb;

-- students table (ashvee)
CREATE TABLE IF NOT EXISTS ashvee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  grade_level VARCHAR(50) NOT NULL,
  attendance ENUM('Present','Absent') DEFAULT 'Absent',
  grade VARCHAR(20) DEFAULT NULL,
  last_login DATETIME DEFAULT NULL,
  last_updated DATETIME DEFAULT NULL
);

-- admins table
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  fullname VARCHAR(150) DEFAULT NULL
);

-- attendance records per date (optional detailed records)
CREATE TABLE IF NOT EXISTS attendance_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  status ENUM('Present','Absent') NOT NULL,
  date DATE NOT NULL,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES ashvee(id) ON DELETE CASCADE
);

-- No sample accounts inserted here. Use setup_admin.php to create the default admin with hashed password.
