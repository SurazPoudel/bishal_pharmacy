<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';
session_start();

if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        set_flash('error', 'Enter username and password.');
        header('Location: login.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT admin_id, password_hash FROM admins WHERE username = :u");
    $stmt->execute([':u' => $username]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, (string)$admin['password_hash'])) {
        set_flash('error', 'Invalid admin login.');
        header('Location: login.php');
        exit;
    }

    $_SESSION['admin_id'] = (int)$admin['admin_id'];
    set_flash('success', 'Welcome, admin.');
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin Login • LifeCare Pharmacy</title>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body>
<main class="container" style="padding:24px 0;">
  <?php $f = get_flash(); if ($f): ?>
    <div class="flash <?php echo htmlspecialchars($f['type']); ?>"><?php echo htmlspecialchars($f['message']); ?></div>
  <?php endif; ?>

  <form class="form" method="post" style="max-width:480px; margin: 0 auto;">
    <h2 style="margin:0;">Admin Login</h2>
    <p class="muted" style="margin:0;">If you don’t have an admin yet, run <code>admin/seed_admin.php</code>.</p>
    <div>
      <label for="username">Username</label>
      <input id="username" name="username" required/>
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required/>
    </div>
    <button class="btn" type="submit">Login</button>
    <a class="btn secondary" href="../index.php">Back to site</a>
  </form>
</main>
</body>
</html>
