<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("
    SELECT 
        p.product_id,
        p.name,
        p.price,
        p.stock,
        p.image_path,
        c.name AS category
    FROM products p
    JOIN categories c ON c.category_id = p.category_id
    WHERE p.is_active = 1
    ORDER BY p.created_at DESC
    LIMIT 8
");

$featured = $stmt->fetchAll();
?>

<section class="hero">
  <h1>LifeCare Pharmacy</h1>
  <p>
    Browse essential medicines and daily health products.
    This is a student project with login, cart, orders, and an admin panel.
  </p>

  <div class="row" style="margin-top:10px;">
    <form class="row" action="products.php" method="get" style="gap:10px; align-items:flex-end;">
      <div>
        <label for="q">Search products</label>
        <input id="q" name="q" placeholder="e.g., Paracetamol, Vitamin C" />
      </div>
      <div style="flex:0;">
        <button class="btn" type="submit">Search</button>
      </div>
    </form>
  </div>
</section>

<h2 style="margin: 6px 0 0;">Featured products</h2>
<p class="muted" style="margin-top:6px;">Latest items added by admin.</p>

<div class="grid">
<?php foreach ($featured as $p): ?>

<?php
$stock = (int)$p['stock'];

if ($stock === 0) {
    $stockText  = 'Not in stock';
    $stockClass = 'out-stock';
} elseif ($stock < 5) {
    $stockText  = 'Limited stock';
    $stockClass = 'limited-stock';
} else {
    $stockText  = 'In stock';
    $stockClass = 'in-stock';
}
?>

<a class="card <?php echo ($stock === 0) ? 'disabled' : ''; ?>"
   href="<?php echo ($stock === 0) ? '#' : 'product.php?id=' . (int)$p['product_id']; ?>">

  <div class="img">
    <?php if (!empty($p['image_path']) && file_exists(__DIR__ . '/' . $p['image_path'])): ?>
      <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="Product image">
    <?php else: ?>
      No image
    <?php endif; ?>
  </div>

  <div class="content">
    <div class="row" style="justify-content:space-between;">
      <strong><?php echo htmlspecialchars($p['name']); ?></strong>
      <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
    </div>

    <div class="row" style="justify-content:space-between; align-items:center;">
      <span class="price">
        Rs. <?php echo number_format((float)$p['price'], 2); ?>
      </span>

      <span class="stock <?php echo $stockClass; ?>">
        <?php echo $stockText; ?>
      </span>
    </div>
  </div>

</a>

<?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
