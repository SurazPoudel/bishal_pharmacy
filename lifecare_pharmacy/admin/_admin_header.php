<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/flash.php';
require_once __DIR__ . '/../config/db.php';

ensure_session();
$flash = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Admin • LifeCare Pharmacy</title>
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="dashboard.php">Admin <span>Panel</span></a>
    <nav class="nav">
      <a href="dashboard.php">Dashboard</a>
      <a href="products.php">Products</a>
      <a href="categories.php">Categories</a>
      <a href="orders.php">Orders</a>
      <a href="users.php">Users</a>
      <a href="export_sales.php">Export CSV</a>
      <a href="admin_logout.php">Logout</a>
    </nav>
  </div>
</header>

<main class="container">
  <?php if ($flash): ?>
    <div class="flash <?php echo htmlspecialchars($flash['type']); ?>">
      <?php echo htmlspecialchars($flash['message']); ?>
    </div>
  <?php endif; ?>
