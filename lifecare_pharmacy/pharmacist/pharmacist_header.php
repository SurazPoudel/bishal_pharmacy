<?php declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/flash.php';

$flash = get_flash();
$pharmacistId = $_SESSION['pharmacist_id'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Pharmacist Dashboard</title>
  <!-- Correct relative path -->
  <link rel="stylesheet" href="../assets/css/styles.css"/>
</head>
<body>
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="dashboard.php">Pharmacist Panel</a>
    <nav class="nav">
      <a href="dashboard.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    </nav>
  </div>
</header>

<main class="container">
<?php if ($flash): ?>
  <div class="flash <?php echo htmlspecialchars($flash['type']); ?>">
    <?php echo htmlspecialchars($flash['message']); ?>
  </div>
<?php endif; ?>
