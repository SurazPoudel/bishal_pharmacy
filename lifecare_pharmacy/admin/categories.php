<?php
declare(strict_types=1);
require_once __DIR__ . '/_admin_header.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    $name = trim((string)($_POST['name'] ?? ''));
    $id = (int)($_POST['category_id'] ?? 0);

    if ($action === 'create') {
        if ($name === '') { set_flash('error', 'Category name required.'); header('Location: categories.php'); exit; }
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:n)");
            $stmt->execute([':n' => $name]);
            set_flash('success', 'Category created.');
        } catch (Throwable $e) {
            set_flash('error', 'Failed to create category (maybe duplicate name).');
        }
        header('Location: categories.php'); exit;
    }

    if ($action === 'update') {
        if ($id <= 0 || $name === '') { set_flash('error', 'Invalid category update.'); header('Location: categories.php'); exit; }
        try {
            $stmt = $pdo->prepare("UPDATE categories SET name = :n WHERE category_id = :id");
            $stmt->execute([':n' => $name, ':id' => $id]);
            set_flash('success', 'Category updated.');
        } catch (Throwable $e) {
            set_flash('error', 'Failed to update category.');
        }
        header('Location: categories.php'); exit;
    }

    if ($action === 'delete') {
        if ($id <= 0) { set_flash('error', 'Invalid category.'); header('Location: categories.php'); exit; }
        $check = $pdo->prepare("SELECT COUNT(*) AS c FROM products WHERE category_id = :id");
        $check->execute([':id' => $id]);
        if ((int)($check->fetch()['c'] ?? 0) > 0) {
            set_flash('error', 'Cannot delete: category has products.');
            header('Location: categories.php'); exit;
        }
        $del = $pdo->prepare("DELETE FROM categories WHERE category_id = :id");
        $del->execute([':id' => $id]);
        set_flash('success', 'Category deleted.');
        header('Location: categories.php'); exit;
    }
}

$cats = $pdo->query("SELECT category_id, name FROM categories ORDER BY name")->fetchAll();

$editId = (int)($_GET['edit'] ?? 0);
$editCat = null;
if ($editId > 0) {
    foreach ($cats as $c) if ((int)$c['category_id'] === $editId) $editCat = $c;
}
?>

<h2 style="margin-top:18px;">Categories</h2>

<div class="row" style="align-items:flex-start; margin-top:12px;">
  <form class="form" method="post" style="min-width:320px;">
    <h3 style="margin:0;"><?php echo $editCat ? 'Edit category' : 'Add category'; ?></h3>
    <input type="hidden" name="action" value="<?php echo $editCat ? 'update' : 'create'; ?>"/>
    <?php if ($editCat): ?>
      <input type="hidden" name="category_id" value="<?php echo (int)$editCat['category_id']; ?>"/>
    <?php endif; ?>
    <div>
      <label for="name">Category name</label>
      <input id="name" name="name" required value="<?php echo htmlspecialchars((string)($editCat['name'] ?? '')); ?>"/>
    </div>
    <button class="btn" type="submit"><?php echo $editCat ? 'Save' : 'Create'; ?></button>
    <?php if ($editCat): ?>
      <a class="btn secondary" href="categories.php">Cancel</a>
    <?php endif; ?>
  </form>

  <div class="form" style="flex:1;">
    <h3 style="margin:0;">All categories</h3>
    <table class="table" style="margin-top:10px;">
      <thead><tr><th>ID</th><th>Name</th><th style="width:210px;">Action</th></tr></thead>
      <tbody>
        <?php foreach ($cats as $c): ?>
          <tr>
            <td><?php echo (int)$c['category_id']; ?></td>
            <td><?php echo htmlspecialchars((string)$c['name']); ?></td>
            <td>
              <a class="btn secondary small" href="categories.php?edit=<?php echo (int)$c['category_id']; ?>">Edit</a>
              <form method="post" action="categories.php" style="display:inline;">
                <input type="hidden" name="action" value="delete"/>
                <input type="hidden" name="category_id" value="<?php echo (int)$c['category_id']; ?>"/>
                <button class="btn secondary small" type="submit" onclick="return confirm('Delete this category?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/_admin_footer.php'; ?>
