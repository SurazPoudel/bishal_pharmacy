<?php declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';

session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if ($name === '' || $email === '' || $password === '') {
        set_flash('error', 'All required fields must be filled.');
        header('Location: register.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Invalid email address.');
        header('Location: register.php');
        exit;
    }

    if (strlen($password) < 6) {
        set_flash('error', 'Password must be at least 6 characters.');
        header('Location: register.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("
            INSERT INTO pharmacists (full_name, email, phone, password_hash)
            VALUES (:n, :e, :p, :h)
        ");
        $stmt->execute([
            ':n' => $name,
            ':e' => $email,
            ':p' => $phone,
            ':h' => $hash
        ]);

        set_flash('success', 'Pharmacist registered successfully. You can login now.');
        header('Location: login.php');
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') { // Duplicate email
            set_flash('error', 'Email already exists.');
        } else {
            set_flash('error', 'Database error: ' . $e->getMessage());
        }
        header('Location: register.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pharmacist Register</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
  <style>
    body { font-family: Arial, sans-serif; background:#f7f7f7; }
    .container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
    h2 { text-align:center; margin-bottom:20px; }
    .form div { margin-bottom:15px; }
    label { display:block; margin-bottom:5px; font-weight:bold; }
    input { width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; }
    button { padding:10px 15px; background:#007bff; color:#fff; border:none; border-radius:4px; cursor:pointer; }
    a.btn.secondary { background:#6c757d; margin-left:10px; padding:10px 15px; color:#fff; border-radius:4px; text-decoration:none; }
    .flash { padding:10px; border-radius:4px; margin-bottom:15px; }
    .flash.success { background:#d4edda; color:#155724; }
    .flash.error { background:#f8d7da; color:#721c24; }
  </style>
</head>
<body>

<main class="container">
  <?php 
    $f = get_flash(); 
    if ($f): 
  ?>
    <div class="flash <?php echo htmlspecialchars($f['type']); ?>">
      <?php echo htmlspecialchars($f['message']); ?>
    </div>
  <?php endif; ?>

  <form class="form" method="post">
    <h2>Pharmacist Registration</h2>

    <div>
      <label>Full Name</label>
      <input name="full_name" required>
    </div>

    <div>
      <label>Email</label>
      <input name="email" type="email" required>
    </div>

    <div>
      <label>Phone</label>
      <input name="phone">
    </div>

    <div>
      <label>Password</label>
      <input name="password" type="password" required>
    </div>

    <button type="submit">Register</button>
    <a class="btn secondary" href="login.php">Login</a>
  </form>
</main>

</body>
</html>
