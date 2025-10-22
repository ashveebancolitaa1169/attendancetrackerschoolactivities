<?php
session_start();
include 'db_connection.php';

$message = '';

if (isset($_POST['signup'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $grade = $conn->real_escape_string($_POST['grade_level']);

    // Check if email already exists
    $stmt = $conn->prepare('SELECT id FROM ashvee WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $message = '<span style="color:red;">Email already registered.</span>';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare('INSERT INTO ashvee (name,email,password,grade_level) VALUES (?,?,?,?)');
        $ins->bind_param('ssss', $name, $email, $hash, $grade);

        if ($ins->execute()) {
            $message = '<span style="color:green;">Registered successfully. You can now login.</span>';
        } else {
            $message = '<span style="color:red;">Error registering. Please try again.</span>';
        }
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset='utf-8'>
<title>Signup</title>
<link rel='stylesheet' href='style.css'>
</head>
<body>
<header>Checkin - Signup</header>
<div class='container'>
    <div class='form'>
        <?php if($message) echo $message; ?>
        <form method='post'>
            <label>Full name</label>
            <input type='text' name='name' required>

            <label>Email</label>
            <input type='email' name='email' required>

            <label>Password</label>
            <input type='password' name='password' required>

            <label>Grade level</label>
            <input type="text" name="grade_level" pattern="[A-Za-z\s]+" title="Letters only" required>

            <button name='signup'>Sign Up</button>
        </form>
        <div class='top-row'><a href='login.php'>Back to login</a></div>
    </div>
</div>
</body>
</html>
