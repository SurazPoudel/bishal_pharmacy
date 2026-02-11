<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin_header.php';
require_admin();

function handle_upload(array $file): ?string {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $maxBytes = 2 * 1024 * 1024; // 2MB
    if ((int)$file['size'] > $maxBytes) return null;

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) return null;

    $ext = $allowed[$mime];
    $name = 'p_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $destRel = 'assets/images/products/' . $name;
    $destAbs = __DIR__ . '/../' . $destRel;

    if (!move_uploaded_file($file['tmp_name'], $destAbs)) return null;
    return $destRel;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['product_id'] ?? 0);

    $category_id = (int)($_POST['category_id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $expiry_date = trim((string)($_POST['expiry_date'] ?? ''));
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($action === 'create' || $action === 'update') {
        if ($category_id <= 0 || $name === '' || $price < 0) {
            set_flash('error', 'Category, name, and valid price are required.');
            header('Location: products.php'); exit;
        }
        $imageRel = null;
        if (!empty($_FILES['image']['name'])) {
            $imageRel = handle_upload($_FILES['image']);
            if (!$imageRel) {
                set_flash('error', 'Image upload failed. Use JPG/PNG/WEBP under 2MB.');
                header('Location: products.php'); exit;
            }
        }

        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, expiry_date, image_path, is_active)
                                       VALUES (:cid, :n, :d, :p, :s, :e, :img, :a)");
                $stmt->execute([
                    ':cid' => $category_id,
                    ':n' => $name,
                    ':d' => $description !== '' ? $description : null,
                    ':p' => $price,
                    ':s' => max(0, $stock),
                    ':e' => $expiry_date !== '' ? $expiry_date : null,
                    ':img' => $imageRel,
                    ':a' => $is_active
                ]);
                set_flash('success', 'Product created.');
            } else {
                if ($id <= 0) throw new RuntimeException('Invalid product');
                $sql = "UPDATE products SET category_id=:cid, name=:n, description=:d, price=:p, stock=:s, expiry_date=:e, is_active=:a";
                $params = [
                    ':cid' => $category_id,
                    ':n' => $name,
                    ':d' => $description !== '' ? $description : null,
                    ':p' => $price,
                    ':s' => max(0, $stock),
                    ':e' => $expiry_date !== '' ? $expiry_date : null,
                    ':a' => $is_active,
                    ':id' => $id
                ];
                if ($imageRel) {
                    $sql .= ", image_path = :img";
                    $params[':img'] = $imageRel;
                }
                $sql .= " WHERE product_id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                set_flash('success', 'Product updated.');
            }
        } catch (Throwable $e) {
            set_flash('error', 'Save failed.');
        }

        header('Location: products.php'); exit;
    }

    if ($action === 'delete') {
        if ($id <= 0) { set_flash('error', 'Invalid product.'); header('Location: products.php'); exit; }
        $del = $pdo->prepare("DELETE FROM products WHERE product_id = :id");
        $del->execute([':id' => $id]);
        set_flash('success', 'Product deleted.');
        header('Location: products.php'); exit;
    }
}

$cats = $pdo->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll();
$products = $pdo->query("SELECT p.product_id, p.name, p.price, p.stock, p.is_active, c.name AS category
                         FROM products p JOIN categories c ON c.category_id = p.category_id
                         ORDER BY p.created_at DESC")->fetchAll();

$editId = (int)($_GET['edit'] ?? 0);
$edit = null;
if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :id");
    $stmt->execute([':id' => $editId]);
    $edit = $stmt->fetch();
}
?>

<h2 style="margin-top:18px;">Products</h2>

<div class="row" style="align-items:flex-start; margin-top:12px;">
  <form class="form" method="post" enctype="multipart/form-data" style="min-width:360px;">
    <h3 style="margin:0;"><?php echo $edit ? 'Edit product' : 'Add product'; ?></h3>
    <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'create'; ?>"/>
    <?php if ($edit): ?>
      <input type="hidden" name="product_id" value="<?php echo (int)$edit['product_id']; ?>"/>
    <?php endif; ?>

    <div>
      <label for="category_id">Category</label>
      <select id="category_id" name="category_id" required>
        <option value="">Select</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?php echo (int)$c['category_id']; ?>"
            <?php echo $edit && (int)$edit['category_id'] === (int)$c['category_id'] ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars((string)$c['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label for="name">Product name</label>
      <input id="name" name="name" required value="<?php echo htmlspecialchars((string)($edit['name'] ?? '')); ?>"/>
    </div>

    <div>
      <label for="description">Description</label>
      <textarea id="description" name="description"><?php echo htmlspecialchars((string)($edit['description'] ?? '')); ?></textarea>
    </div>

    <div class="row">
      <div>
        <label for="price">Price (Rs.)</label>
        <input id="price" name="price" type="number" step="0.01" min="0" required value="<?php echo htmlspecialchars((string)($edit['price'] ?? '0')); ?>"/>
      </div>
      <div>
        <label for="stock">Stock</label>
        <input id="stock" name="stock" type="number" min="0" required value="<?php echo htmlspecialchars((string)($edit['stock'] ?? '0')); ?>"/>
      </div>
    </div>

    <div>
      <label for="expiry_date">Expiry date (optional)</label>
      <input id="expiry_date" name="expiry_date" type="date" value="<?php echo htmlspecialchars((string)($edit['expiry_date'] ?? '')); ?>"/>
    </div>

    <div>
      <label for="image">Product image (JPG/PNG/WEBP ≤ 2MB)</label>
      <input id="image" name="image" type="file" accept="image/*"/>
      <?php if ($edit && !empty($edit['image_path'])): ?>
        <div class="muted">Current: <?php echo htmlspecialchars((string)$edit['image_path']); ?></div>
      <?php endif; ?>
    </div>

    <label style="display:flex; align-items:center; gap:10px;">
      <input type="checkbox" name="is_active" <?php echo (!$edit || (int)$edit['is_active'] === 1) ? 'checked' : ''; ?> style="width:auto;"/>
      Active (visible to customers)
    </label>

    <button class="btn" type="submit"><?php echo $edit ? 'Save' : 'Create'; ?></button>
    <?php if ($edit): ?>
      <a class="btn secondary" href="products.php">Cancel</a>
    <?php endif; ?>
  </form>

  <div class="form" style="flex:1;">
    <div class="row" style="justify-content:space-between; align-items:center;">
      <h3 style="margin:0;">All products</h3>
      <div class="muted"><?php echo count($products); ?> item(s)</div>
    </div>

    <table class="table" style="margin-top:10px;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Active</th>
          <th style="width:230px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?php echo (int)$p['product_id']; ?></td>
            <td><?php echo htmlspecialchars((string)$p['name']); ?></td>
            <td><?php echo htmlspecialchars((string)$p['category']); ?></td>
            <td>Rs. <?php echo number_format((float)$p['price'], 2); ?></td>
            <td><?php echo (int)$p['stock']; ?></td>
            <td><?php echo ((int)$p['is_active'] === 1) ? 'Yes' : 'No'; ?></td>
            <td>
              <a class="btn secondary small" href="products.php?edit=<?php echo (int)$p['product_id']; ?>">Edit</a>
              <form method="post" action="products.php" style="display:inline;">
                <input type="hidden" name="action" value="delete"/>
                <input type="hidden" name="product_id" value="<?php echo (int)$p['product_id']; ?>"/>
                <button class="btn secondary small" type="submit" onclick="return confirm('Delete this product?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
