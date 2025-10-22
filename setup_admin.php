<?php
// Run this once to create the default admin user with a hashed password.
// After running, delete or secure this file.
include 'db_connection.php';
$username = 'admin';
$password = 'admin123'; // default password
$fullname = 'Main Admin';
// check if exists
$stmt = $conn->prepare('SELECT id FROM admins WHERE username=?');
$stmt->bind_param('s',$username);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $conn->prepare('INSERT INTO admins (username,password,fullname) VALUES (?,?,?)');
    $ins->bind_param('sss', $username, $hash, $fullname);
    if ($ins->execute()) {
        echo 'Admin created. Username: admin / Password: admin123. Please delete setup_admin.php for security.';
    } else {
        echo 'Error creating admin.';
    }
} else {
    echo 'Admin already exists.';
}
?>