<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/flash.php';
ensure_session();
$flash = get_flash();
$userId = current_user_id();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>LifeCare Pharmacy</title>
  <link rel="stylesheet" href="assets/css/styles.css"/>
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="index.php">LifeCare <span>Pharmacy</span></a>
    <nav class="nav">
      <a href="index.php">Home</a>
      <a href="products.php">Products</a>
      <a href="cart.php">Cart</a>
      <a href="account.php"><?php echo $userId ? 'My Account' : 'Login / Register'; ?></a>
    </nav>
  </div>
</header>

<main class="container">
  <?php if ($flash): ?>
    <div class="flash <?php echo htmlspecialchars($flash['type']); ?>">
      <?php echo htmlspecialchars($flash['message']); ?>
    </div>
  <?php endif; ?>
