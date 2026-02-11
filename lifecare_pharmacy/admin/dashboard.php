<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin_header.php';
require_admin();

$stats = [
  'users' => (int)($pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()['c'] ?? 0),
  'products' => (int)($pdo->query("SELECT COUNT(*) AS c FROM products")->fetch()['c'] ?? 0),
  'orders' => (int)($pdo->query("SELECT COUNT(*) AS c FROM orders")->fetch()['c'] ?? 0),
  'pending' => (int)($pdo->query("SELECT COUNT(*) AS c FROM orders WHERE status='Pending'")->fetch()['c'] ?? 0),
  'low_stock' => (int)($pdo->query("SELECT COUNT(*) AS c FROM products WHERE stock <= 5")->fetch()['c'] ?? 0),
];

$recent = $pdo->query("SELECT o.order_id, o.total_amount, o.status, o.created_at, u.full_name
                       FROM orders o JOIN users u ON u.user_id = o.user_id
                       ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
?>

<h2 style="margin-top:18px;">Dashboard</h2>

<div class="grid" style="grid-template-columns: repeat(5, 1fr);">
  <div class="card"><div class="content"><div class="muted">Users</div><div class="price"><?php echo $stats['users']; ?></div></div></div>
  <div class="card"><div class="content"><div class="muted">Products</div><div class="price"><?php echo $stats['products']; ?></div></div></div>
  <div class="card"><div class="content"><div class="muted">Orders</div><div class="price"><?php echo $stats['orders']; ?></div></div></div>
  <div class="card"><div class="content"><div class="muted">Pending</div><div class="price"><?php echo $stats['pending']; ?></div></div></div>
  <div class="card"><div class="content"><div class="muted">Low stock (≤5)</div><div class="price"><?php echo $stats['low_stock']; ?></div></div></div>
</div>

<h3 style="margin: 6px 0 0;">Recent orders</h3>
<table class="table" style="margin-top:10px;">
  <thead>
    <tr>
      <th>Order</th>
      <th>Customer</th>
      <th>Status</th>
      <th>Total</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($recent as $r): ?>
      <tr>
        <td><a href="orders.php?order_id=<?php echo (int)$r['order_id']; ?>" style="text-decoration:underline;">#<?php echo (int)$r['order_id']; ?></a></td>
        <td><?php echo htmlspecialchars((string)$r['full_name']); ?></td>
        <td><?php echo htmlspecialchars((string)$r['status']); ?></td>
        <td>Rs. <?php echo number_format((float)$r['total_amount'], 2); ?></td>
        <td><?php echo htmlspecialchars((string)$r['created_at']); ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
