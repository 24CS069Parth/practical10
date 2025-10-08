<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// 🔒 Advanced Extension: Session timeout (10 minutes)
$timeout_duration = 600; // 600 seconds = 10 min
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: index.php?timeout=1");
    exit();
}

// Update login time to extend session
$_SESSION['login_time'] = time();

$userEmail = $_SESSION['user'];
$userRole = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Welcome, <?php echo $userEmail; ?> 🎉</h2>
    <p>Role: <strong><?php echo ucfirst($userRole); ?></strong></p>
    <p>Last Login: <?php echo $_SESSION['last_login']; ?></p>
    <a href="logout.php" class="btn">Logout</a>

    <?php if ($userRole === 'admin'): ?>
      <div class="admin-section">
        <h3>🛠 Admin Controls</h3>
        <ul>
          <li>Manage Users</li>
          <li>View Reports</li>
          <li>Update Events</li>
        </ul>
      </div>
    <?php else: ?>
      <div class="user-section">
        <h3>📅 User Dashboard</h3>
        <p>You can view and register for upcoming events.</p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
