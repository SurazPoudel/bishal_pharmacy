<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$q = trim((string)($_GET['q'] ?? ''));
$cat = (int)($_GET['cat'] ?? 0);
$min = ($_GET['min'] ?? '');
$max = ($_GET['max'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$cats = $pdo->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll();

$where = ["p.is_active = 1"];
$params = [];

if ($q !== '') {
    $where[] = "p.name LIKE :q";
    $params[':q'] = '%' . $q . '%';
}
if ($cat > 0) {
    $where[] = "p.category_id = :cat";
    $params[':cat'] = $cat;
}
if ($min !== '' && is_numeric($min)) {
    $where[] = "p.price >= :min";
    $params[':min'] = (float)$min;
}
if ($max !== '' && is_numeric($max)) {
    $where[] = "p.price <= :max";
    $params[':max'] = (float)$max;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM products p WHERE {$whereSql}");
$countStmt->execute($params);
$total = (int)($countStmt->fetch()['cnt'] ?? 0);
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT p.product_id, p.name, p.price, p.stock, p.image_path, c.name AS category
        FROM products p
        JOIN categories c ON c.category_id = p.category_id
        WHERE {$whereSql}
        ORDER BY p.created_at DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

function build_query(array $overrides = []): string {
    $params = $_GET;
    foreach ($overrides as $k => $v) $params[$k] = $v;
    return http_build_query($params);
}
?>

<h2 style="margin-top:18px;">Products</h2>

<form class="form" method="get" action="products.php">
  <div class="row">
    <div>
      <label for="q">Search</label>
      <input id="q" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search by product name"/>
    </div>
    <div>
      <label for="cat">Category</label>
      <select id="cat" name="cat">
        <option value="0">All categories</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?php echo (int)$c['category_id']; ?>" <?php echo ($cat === (int)$c['category_id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($c['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="row">
    <div>
      <label for="min">Min price</label>
      <input id="min" name="min" value="<?php echo htmlspecialchars((string)$min); ?>" placeholder="0"/>
    </div>
    <div>
      <label for="max">Max price</label>
      <input id="max" name="max" value="<?php echo htmlspecialchars((string)$max); ?>" placeholder="1000"/>
    </div>
  </div>

  <div class="row" style="justify-content:flex-end;">
    <div style="flex:0;">
      <button class="btn" type="submit">Apply</button>
      <a class="btn secondary" href="products.php">Reset</a>
    </div>
  </div>
</form>

<p class="muted" style="margin:12px 0 0;"><?php echo $total; ?> result(s)</p>

<div class="grid">
  <?php foreach ($rows as $p): ?>
    <a class="card" href="product.php?id=<?php echo (int)$p['product_id']; ?>">
      <div class="img">
        <?php if (!empty($p['image_path']) && file_exists(__DIR__ . '/' . $p['image_path'])): ?>
          <img src="<?php echo htmlspecialchars($p['image_path']); ?>" alt="Product image"/>
        <?php else: ?>
          No image
        <?php endif; ?>
      </div>
      <div class="content">
        <div class="row" style="justify-content:space-between;">
          <strong><?php echo htmlspecialchars($p['name']); ?></strong>
          <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
        </div>
        <div class="row" style="justify-content:space-between;">
          <span class="price">Rs. <?php echo number_format((float)$p['price'], 2); ?></span>
          <span class="muted"><?php echo ((int)$p['stock'] > 0) ? 'In stock' : 'Out of stock'; ?></span>
        </div>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<div class="row" style="justify-content:space-between; margin: 16px 0;">
  <div class="muted">Page <?php echo $page; ?> of <?php echo $totalPages; ?></div>
  <div style="display:flex; gap:8px;">
    <?php if ($page > 1): ?>
      <a class="btn secondary small" href="products.php?<?php echo htmlspecialchars(build_query(['page' => $page-1])); ?>">Prev</a>
    <?php endif; ?>
    <?php if ($page < $totalPages): ?>
      <a class="btn secondary small" href="products.php?<?php echo htmlspecialchars(build_query(['page' => $page+1])); ?>">Next</a>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
