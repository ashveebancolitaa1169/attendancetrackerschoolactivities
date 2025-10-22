<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "attendancedb";

// Connect to MySQL (without selecting database first)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Create the database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    // echo "✅ Database checked/created successfully.<br>";
} else {
    die("❌ Error creating database: " . $conn->error);
}

// Now connect to the specific database
$conn->select_db($dbname);

// Create the admins table if it doesn’t exist
$tableAdmins = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    grade_level VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($tableAdmins);

// Create the students table if it doesn’t exist
$tableStudents = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    grade_level VARCHAR(50),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($tableStudents);

// Create the attendance table if it doesn’t exist
$tableAttendance = "CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    activity_name VARCHAR(100),
    date DATE,
    status ENUM('Present','Absent','Late') DEFAULT 'Present',
    score VARCHAR(20),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
)";
$conn->query($tableAttendance);

// ✅ Create a default admin account if not already there
$checkAdmin = $conn->query("SELECT * FROM admins WHERE username='admin'");
if ($checkAdmin->num_rows == 0) {
    $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password, fullname, grade_level)
                  VALUES ('admin', '$defaultPassword', 'Default Admin', 'All Levels')");
}

?>
