<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/includes/auth.php';
$userId = current_user_id();

$next = trim((string)($_GET['next'] ?? ''));
if ($next === '') $next = 'index.php';

$user = null;
$orders = [];
if ($userId) {
    $uStmt = $pdo->prepare("SELECT user_id, full_name, email, phone, address, created_at FROM users WHERE user_id = :id");
    $uStmt->execute([':id' => $userId]);
    $user = $uStmt->fetch();

    $oStmt = $pdo->prepare("SELECT order_id, total_amount, payment_method, status, created_at
                            FROM orders WHERE user_id = :uid ORDER BY created_at DESC LIMIT 20");
    $oStmt->execute([':uid' => $userId]);
    $orders = $oStmt->fetchAll();
}
?>

<h2 style="margin-top:18px;">My Account</h2>

<?php if (!$userId): ?>
  <div class="row" style="margin-top:12px; align-items:flex-start;">
    <form class="form" action="api/login.php" method="post">
      <h3 style="margin:0;">Login</h3>
      <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>"/>
      <div>
        <label for="login_email">Email</label>
        <input id="login_email" name="email" type="email" required/>
      </div>
      <div>
        <label for="login_password">Password</label>
        <input id="login_password" name="password" type="password" required/>
      </div>
      <button class="btn" type="submit">Login</button>
      <p class="muted" style="margin:0;">Admin? Go to <a href="admin/login.php" style="text-decoration:underline;">Admin Login</a></p>
    </form>

    <form class="form" action="api/register.php" method="post">
      <h3 style="margin:0;">Register</h3>
      <div class="row">
        <div>
          <label for="full_name">Full name</label>
          <input id="full_name" name="full_name" required/>
        </div>
        <div>
          <label for="phone">Phone</label>
          <input id="phone" name="phone" />
        </div>
      </div>
      <div>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required/>
      </div>
      <div>
        <label for="address">Address</label>
        <input id="address" name="address" />
      </div>
      <div class="row">
        <div>
          <label for="password">Password</label>
          <input id="password" name="password" type="password" minlength="6" required/>
        </div>
        <div>
          <label for="confirm_password">Confirm password</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="6" required/>
        </div>
      </div>
      <button class="btn" type="submit">Create account</button>
      <p class="muted" style="margin:0;">Passwords are stored securely using hashing.</p>
    </form>
  </div>

<?php else: ?>
  <div class="row" style="margin-top:12px; align-items:flex-start;">
    <div class="form">
      <div class="row" style="justify-content:space-between; align-items:center;">
        <h3 style="margin:0;">Profile</h3>
        <a class="btn secondary small" href="api/logout.php">Logout</a>
      </div>

      <form action="api/profile_update.php" method="post" class="form" style="border:none; padding:0;">
        <div class="row">
          <div>
            <label for="p_name">Full name</label>
            <input id="p_name" name="full_name" value="<?php echo htmlspecialchars((string)$user['full_name']); ?>" required/>
          </div>
          <div>
            <label for="p_phone">Phone</label>
            <input id="p_phone" name="phone" value="<?php echo htmlspecialchars((string)($user['phone'] ?? '')); ?>"/>
          </div>
        </div>
        <div>
          <label for="p_address">Address</label>
          <input id="p_address" name="address" value="<?php echo htmlspecialchars((string)($user['address'] ?? '')); ?>"/>
        </div>
        <button class="btn" type="submit">Save changes</button>
      </form>

      <div class="muted">Member since: <?php echo htmlspecialchars((string)$user['created_at']); ?></div>
    </div>

    <div class="form">
      <h3 style="margin:0;">Order history</h3>
      <?php if (!$orders): ?>
        <p class="muted">No orders yet.</p>
        <a class="btn" href="products.php">Start shopping</a>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>Order</th>
              <th>Status</th>
              <th>Payment</th>
              <th>Total</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td>#<?php echo (int)$o['order_id']; ?></td>
                <td><?php echo htmlspecialchars((string)$o['status']); ?></td>
                <td><?php echo htmlspecialchars((string)$o['payment_method']); ?></td>
                <td>Rs. <?php echo number_format((float)$o['total_amount'], 2); ?></td>
                <td><?php echo htmlspecialchars((string)$o['created_at']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
