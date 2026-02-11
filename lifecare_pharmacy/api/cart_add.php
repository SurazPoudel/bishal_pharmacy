<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_json.php';

ensure_session();
$userId = current_user_id();
if (!$userId) {
    json_response(401, ['message' => 'Please login to use cart.']);
}

$data = json_input();
$productId = (int)($data['product_id'] ?? 0);
$qty = (int)($data['quantity'] ?? 1);
if ($productId <= 0) json_response(400, ['message' => 'Invalid product.']);
if ($qty <= 0) $qty = 1;
if ($qty > 99) $qty = 99;

$pStmt = $pdo->prepare("SELECT stock, is_active FROM products WHERE product_id = :id");
$pStmt->execute([':id' => $productId]);
$p = $pStmt->fetch();
if (!$p || (int)$p['is_active'] !== 1) json_response(404, ['message' => 'Product not found.']);
if ((int)$p['stock'] <= 0) json_response(400, ['message' => 'Out of stock.']);

$maxQty = min(99, (int)$p['stock']);

$pdo->beginTransaction();
try {
    $exists = $pdo->prepare("SELECT quantity FROM cart_items WHERE user_id = :uid AND product_id = :pid");
    $exists->execute([':uid' => $userId, ':pid' => $productId]);
    $row = $exists->fetch();

    if ($row) {
        $newQty = min($maxQty, (int)$row['quantity'] + $qty);
        $upd = $pdo->prepare("UPDATE cart_items SET quantity = :q WHERE user_id = :uid AND product_id = :pid");
        $upd->execute([':q' => $newQty, ':uid' => $userId, ':pid' => $productId]);
    } else {
        $ins = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:uid, :pid, :q)");
        $ins->execute([':uid' => $userId, ':pid' => $productId, ':q' => min($qty, $maxQty)]);
    }

    $pdo->commit();
    json_response(200, ['message' => 'Added to cart.']);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(500, ['message' => 'Failed to add to cart.']);
}
