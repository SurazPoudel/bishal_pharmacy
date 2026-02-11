<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Invalid product.');
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare("SELECT p.*, c.name AS category
                       FROM products p
                       JOIN categories c ON c.category_id = p.category_id
                       WHERE p.product_id = :id AND p.is_active = 1");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    set_flash('error', 'Product not found.');
    header('Location: products.php');
    exit;
}

$inStock = ((int)$p['stock'] > 0);
?>

<div class="row" style="margin-top:18px;">
  <div class="card" style="flex:1; min-width:280px;">
    <div class="img" style="height:320px;">
      <?php if (!empty($p['image_path']) && file_exists(__DIR__ . '/' . $p['image_path'])): ?>
        <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="Product image"/>
      <?php else: ?>
        No image
      <?php endif; ?>
    </div>
  </div>

  <div style="flex:1; min-width:280px; display:grid; gap:10px;">
    <div>
      <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
      <h2 style="margin:10px 0 6px;"><?php echo htmlspecialchars($p['name']); ?></h2>
      <div class="muted">
        <?php echo $inStock ? 'In stock' : 'Out of stock'; ?>
        <?php if (!empty($p['expiry_date'])): ?>
          • Expiry: <?php echo htmlspecialchars($p['expiry_date']); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="price" style="font-size:22px;">Rs. <?php echo number_format((float)$p['price'], 2); ?></div>

    <div class="card" style="padding:14px;">
      <strong>Description</strong>
      <p class="muted" style="margin:8px 0 0; line-height:1.5;">
        <?php echo nl2br(htmlspecialchars((string)$p['description'])); ?>
      </p>
    </div>

    <div class="row" style="align-items:flex-end;">
      <div style="max-width:180px;">
        <label for="qty">Quantity</label>
        <input id="qty" type="number" min="1" value="1" <?php echo $inStock ? '' : 'disabled'; ?>/>
      </div>
      <div style="flex:0;">
        <button class="btn" onclick="addToCart(<?php echo (int)$p['product_id']; ?>)" <?php echo $inStock ? '' : 'disabled'; ?>>
          Add to cart
        </button>
      </div>
    </div>

    <p class="muted" style="margin:0;">
      Note: This is a demo system. Always consult a pharmacist/doctor for medication advice.
    </p>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
