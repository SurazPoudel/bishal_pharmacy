<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$userId = current_user_id();

$stmt = $pdo->prepare("SELECT ci.product_id, ci.quantity, p.name, p.price, p.stock, p.image_path
                       FROM cart_items ci
                       JOIN products p ON p.product_id = ci.product_id
                       WHERE ci.user_id = :uid AND p.is_active = 1
                       ORDER BY ci.created_at DESC");
$stmt->execute([':uid' => $userId]);
$items = $stmt->fetchAll();

$total = 0.0;
foreach ($items as $it) $total += ((float)$it['price'] * (int)$it['quantity']);
?>

<h2 style="margin-top:18px;">Your Cart</h2>

<?php if (!$items): ?>
  <div class="card" style="padding:16px; margin-top:12px;">
    <p class="muted" style="margin:0;">Your cart is empty.</p>
    <div style="margin-top:10px;">
      <a class="btn" href="products.php">Browse products</a>
    </div>
  </div>
<?php else: ?>
  <table class="table" style="margin-top:12px;">
    <thead>
      <tr>
        <th>Product</th>
        <th style="width:160px;">Quantity</th>
        <th style="width:160px;">Price</th>
        <th style="width:140px;">Total</th>
        <th style="width:120px;">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): 
        $lineTotal = (float)$it['price'] * (int)$it['quantity'];
      ?>
        <tr>
          <td>
            <div class="row" style="gap:12px; align-items:center;">
              <div class="img" style="width:64px; height:64px; border-radius:12px; overflow:hidden;">
                <?php if (!empty($it['image_path']) && file_exists(__DIR__ . '/' . $it['image_path'])): ?>
                  <img src="<?php echo htmlspecialchars($it['image_path']); ?>" alt=""/>
                <?php else: ?>
                  Img
                <?php endif; ?>
              </div>
              <div>
                <strong><?php echo htmlspecialchars($it['name']); ?></strong>
                <div class="muted">Stock: <?php echo (int)$it['stock']; ?></div>
              </div>
            </div>
          </td>
          <td>
            <input type="number" min="1" max="<?php echo max(1, (int)$it['stock']); ?>" value="<?php echo (int)$it['quantity']; ?>"
              onchange="updateCart(<?php echo (int)$it['product_id']; ?>, parseInt(this.value, 10))"/>
          </td>
          <td>Rs. <?php echo number_format((float)$it['price'], 2); ?></td>
          <td>Rs. <?php echo number_format($lineTotal, 2); ?></td>
          <td>
            <button class="btn secondary small" onclick="removeFromCart(<?php echo (int)$it['product_id']; ?>)">Remove</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="row" style="margin-top:16px; align-items:flex-start;">
    <div class="card" style="padding:16px;">
      <strong>Cart summary</strong>
      <p class="muted" style="margin:8px 0 0;">Total: <span class="price">Rs. <?php echo number_format($total, 2); ?></span></p>
      <p class="muted" style="margin:6px 0 0;">Delivery and taxes are not calculated in this demo.</p>
    </div>

    <form class="form" action="api/checkout.php" method="post">
      <h3 style="margin:0;">Checkout</h3>
      <div>
        <label for="delivery_address">Delivery address</label>
        <input id="delivery_address" name="delivery_address" required placeholder="Your full address"/>
      </div>
      <div>
        <label for="payment_method">Payment method</label>
        <select id="payment_method" name="payment_method">
          <option value="COD">Cash on Delivery</option>
          <option value="Card">Card (demo)</option>
          <option value="eSewa">eSewa (demo)</option>
        </select>
      </div>
      <button class="btn" type="submit">Place order</button>
      <p class="muted" style="margin:0;">After placing an order, you can see it in My Account → Order history.</p>
    </form>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
