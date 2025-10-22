<?php
// Connect to MySQL
$conn = new mysqli('localhost', 'root', '', 'attendancedb');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected to the database successfully!<br>";
}

// Test table query
$result = $conn->query("SELECT * FROM ashvee");

if ($result) {
    echo "Table exists and query worked!<br>";
    echo "Number of rows: " . $result->num_rows;
} else {
    echo "Error: " . $conn->error;
}
?>
