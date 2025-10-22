<?php
include 'db_connection.php';
// create default admin if none exists
$username = 'admin';
$password_plain = 'admin123';
$fullname = 'Administrator';

$stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo 'Admin already exists.';
    exit;
}
$stmt->close();

$hashed = password_hash($password_plain, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password, fullname) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $username, $hashed, $fullname);
if ($stmt->execute()) {
    echo "Admin created. Username: {$username} Password: {$password_plain}";
} else {
    echo 'Error: ' . $conn->error;
}
$stmt->close();
$conn->close();
?>