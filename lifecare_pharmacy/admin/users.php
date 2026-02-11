<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin_header.php';
require_admin();

$users = $pdo->query("SELECT user_id, full_name, email, phone, address, created_at
                      FROM users ORDER BY created_at DESC LIMIT 200")->fetchAll();
?>

<h2 style="margin-top:18px;">Users</h2>

<table class="table" style="margin-top:12px;">
  <thead>
    <tr>
      <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Joined</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo (int)$u['user_id']; ?></td>
        <td><?php echo htmlspecialchars((string)$u['full_name']); ?></td>
        <td><?php echo htmlspecialchars((string)$u['email']); ?></td>
        <td><?php echo htmlspecialchars((string)($u['phone'] ?? '')); ?></td>
        <td><?php echo htmlspecialchars((string)($u['address'] ?? '')); ?></td>
        <td><?php echo htmlspecialchars((string)$u['created_at']); ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
