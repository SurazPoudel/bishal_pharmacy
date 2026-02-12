<?php declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';
session_start();

// Redirect if already logged in
if (isset($_SESSION['pharmacist_id'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        set_flash('error', 'Enter email and password.');
        header('Location: login.php');
        exit;
    }

    // Correct column names with is_active check
    $stmt = $pdo->prepare("
        SELECT pharmacist_id, password_hash, is_active
        FROM pharmacists
        WHERE email = :e
    ");
    $stmt->execute([':e' => $email]);
    $pharmacist = $stmt->fetch();

    if (
        !$pharmacist ||                  // No record
        $pharmacist['is_active'] != 1 || // Not active
        !password_verify($password, $pharmacist['password_hash'])
    ) {
        set_flash('error', 'Invalid login.');
        header('Location: login.php');
        exit;
    }

    $_SESSION['pharmacist_id'] = (int)$pharmacist['pharmacist_id'];
    set_flash('success', 'Welcome pharmacist.');
    header('Location: dashboard.php');
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Pharmacist Login</title>
<link rel="stylesheet" href="../assets/css/styles.css">
<style>
body { font-family: Arial, sans-serif; background:#f7f7f7; }
.container { max-width:400px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; }
label { display:block; margin-bottom:5px; font-weight:bold; }
input { width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; }
button { padding:10px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; width:100%; }
.flash { padding:10px; border-radius:4px; margin-bottom:15px; }
.flash.success { background:#d4edda; color:#155724; }
.flash.error { background:#f8d7da; color:#721c24; }
a { text-decoration:none; display:block; text-align:center; margin-top:10px; color:#007bff; }
</style>
</head>
<body>
<main class="container">
  <?php $f = get_flash(); if ($f): ?>
    <div class="flash <?php echo htmlspecialchars($f['type']); ?>">
      <?php echo htmlspecialchars($f['message']); ?>
    </div>
  <?php endif; ?>
  <form method="post">
    <h2>Pharmacist Login</h2>
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <button type="submit">Login</button>
    <a href="register.php">Register</a>
  </form>
</main>
</body>
</html>
