<?php
session_start();
include 'db_connection.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, password, fullname FROM admins WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $admin = $res->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_fullname'] = $admin['fullname'];
            header('Location: dashboardadmin.php');
            exit();
        } else { $error = 'Invalid credentials.'; }
    } else { $error = 'Invalid credentials.'; }
    $stmt->close();
}
?> 
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head><body class="bg-gray-50">
<div class="max-w-md mx-auto mt-20">
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Admin Login</h2>
    <?php if ($error) echo '<p class="text-red-600">' . htmlspecialchars($error) . '</p>'; ?>
    <form method="post">
      <label class="block">Username</label>
      <input name="username" required class="w-full p-2 border rounded mb-3" />
      <label class="block">Password</label>
      <input type="password" name="password" required class="w-full p-2 border rounded mb-4" />
      <button class="w-full bg-indigo-600 text-white p-2 rounded">Login</button>
    </form>
  </div>
</div>
</body></html>