<?php
session_start();
include 'users.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));

    if (isset($users[$email]) && $users[$email]['password'] === $password) {
        // Start session
        $_SESSION['user'] = $email;
        $_SESSION['role'] = $users[$email]['role'];
        $_SESSION['last_login'] = date("Y-m-d H:i:s");
        $_SESSION['login_time'] = time(); // for timeout

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <form method="POST" action="">
    <h2>🔐 Login</h2>
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
  </form>
</body>
</html>
