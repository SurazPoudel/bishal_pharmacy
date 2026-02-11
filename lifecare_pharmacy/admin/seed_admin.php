<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';
session_start();



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '' || strlen($password) < 6) {
        set_flash('error', 'Username required and password must be at least 6 characters.');
        header('Location: seed_admin.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (:u, :h)");
        $stmt->execute([':u' => $username, ':h' => $hash]);
        set_flash('success', 'Admin created. You can login now.');
        header('Location: login.php');
        exit;
    } catch (Throwable $e) {
        set_flash('error', 'Failed to create admin (maybe username already exists).');
        header('Location: seed_admin.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Create Admin • LifeCare Pharmacy</title>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body>
<main class="container" style="padding:24px 0;">
  <?php $f = get_flash(); if ($f): ?>
    <div class="flash <?php echo htmlspecialchars($f['type']); ?>"><?php echo htmlspecialchars($f['message']); ?></div>
  <?php endif; ?>

  <form class="form" method="post" style="max-width:520px; margin: 0 auto;">
    <h2 style="margin:0;">Create First Admin</h2>
    <p class="muted" style="margin:0;">Create a secure admin account for the admin panel.</p>
    <div>
      <label for="username">Username</label>
      <input id="username" name="username" required/>
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" minlength="6" required/>
    </div>
    <button class="btn" type="submit">Create admin</button>
    <a class="btn secondary" href="login.php">Go to login</a>
  </form>
</main>
</body>
</html>
