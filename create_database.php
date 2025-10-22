<?php
$servername = "localhost";
$username = "root";
$password = "";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS attendancedb";
if ($conn->query($sql) === TRUE) {
    echo "Database 'attendancedb' created successfully.";
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();
?>
