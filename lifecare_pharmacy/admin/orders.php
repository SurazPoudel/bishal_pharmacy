<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin_header.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $status = trim((string)($_POST['status'] ?? 'Pending'));
    $allowed = ['Pending','Confirmed','Shipped','Delivered','Cancelled'];
    if (!in_array($status, $allowed, true)) $status = 'Pending';

    if ($orderId > 0) {
        $stmt = $pdo->prepare("UPDATE orders SET status = :s WHERE order_id = :id");
        $stmt->execute([':s' => $status, ':id' => $orderId]);
        set_flash('success', 'Order updated.');
    }
    header('Location: orders.php?order_id=' . $orderId);
    exit;
}

$filterId = (int)($_GET['order_id'] ?? 0);

$orders = $pdo->query("SELECT o.order_id, o.total_amount, o.payment_method, o.status, o.created_at,
                              u.full_name, u.email
                       FROM orders o
                       JOIN users u ON u.user_id = o.user_id
                       ORDER BY o.created_at DESC
                       LIMIT 50")->fetchAll();

$selected = null;
$items = [];
if ($filterId > 0) {
    $stmt = $pdo->prepare("SELECT o.*, u.full_name, u.email, u.phone
                           FROM orders o JOIN users u ON u.user_id = o.user_id
                           WHERE o.order_id = :id");
    $stmt->execute([':id' => $filterId]);
    $selected = $stmt->fetch();

    if ($selected) {
        $it = $pdo->prepare("SELECT oi.quantity, oi.unit_price, p.name
                             FROM order_items oi JOIN products p ON p.product_id = oi.product_id
                             WHERE oi.order_id = :id");
        $it->execute([':id' => $filterId]);
        $items = $it->fetchAll();
    }
}
?>

<h2 style="margin-top:18px;">Orders</h2>

<div class="row" style="align-items:flex-start; margin-top:12px;">
  <div class="form" style="flex:1;">
    <h3 style="margin:0;">Recent orders</h3>
    <table class="table" style="margin-top:10px;">
      <thead>
        <tr>
          <th>Order</th><th>Customer</th><th>Status</th><th>Total</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><a href="orders.php?order_id=<?php echo (int)$o['order_id']; ?>" style="text-decoration:underline;">#<?php echo (int)$o['order_id']; ?></a></td>
            <td><?php echo htmlspecialchars((string)$o['full_name']); ?></td>
            <td><?php echo htmlspecialchars((string)$o['status']); ?></td>
            <td>Rs. <?php echo number_format((float)$o['total_amount'], 2); ?></td>
            <td><?php echo htmlspecialchars((string)$o['created_at']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="form" style="min-width:360px;">
    <h3 style="margin:0;">Order details</h3>
    <?php if (!$selected): ?>
      <p class="muted">Click an order number to view details.</p>
    <?php else: ?>
      <div class="muted">Order: <strong>#<?php echo (int)$selected['order_id']; ?></strong></div>
      <div class="muted">Customer: <?php echo htmlspecialchars((string)$selected['full_name']); ?> (<?php echo htmlspecialchars((string)$selected['email']); ?>)</div>
      <div class="muted">Payment: <?php echo htmlspecialchars((string)$selected['payment_method']); ?></div>
      <div class="muted">Address: <?php echo htmlspecialchars((string)$selected['delivery_address']); ?></div>
      <div class="muted">Total: Rs. <?php echo number_format((float)$selected['total_amount'], 2); ?></div>

      <table class="table" style="margin-top:10px;">
        <thead><tr><th>Item</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): 
            $line = (float)$it['unit_price'] * (int)$it['quantity'];
          ?>
            <tr>
              <td><?php echo htmlspecialchars((string)$it['name']); ?></td>
              <td><?php echo (int)$it['quantity']; ?></td>
              <td>Rs. <?php echo number_format((float)$it['unit_price'], 2); ?></td>
              <td>Rs. <?php echo number_format($line, 2); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <form method="post" style="margin-top:10px;">
        <input type="hidden" name="order_id" value="<?php echo (int)$selected['order_id']; ?>"/>
        <label for="status">Update status</label>
        <select id="status" name="status">
          <?php foreach (['Pending','Confirmed','Shipped','Delivered','Cancelled'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo ($selected['status'] === $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit" style="margin-top:10px;">Save</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
