<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_json.php';

ensure_session();
$userId = current_user_id();
if (!$userId) json_response(401, ['message' => 'Please login to use cart.']);

$data = json_input();
$productId = (int)($data['product_id'] ?? 0);
$qty = (int)($data['quantity'] ?? 0);
if ($productId <= 0) json_response(400, ['message' => 'Invalid product.']);

if ($qty <= 0) {
    $del = $pdo->prepare("DELETE FROM cart_items WHERE user_id = :uid AND product_id = :pid");
    $del->execute([':uid' => $userId, ':pid' => $productId]);
    json_response(200, ['message' => 'Removed from cart.']);
}

$pStmt = $pdo->prepare("SELECT stock FROM products WHERE product_id = :id AND is_active = 1");
$pStmt->execute([':id' => $productId]);
$p = $pStmt->fetch();
if (!$p) json_response(404, ['message' => 'Product not found.']);
$maxQty = max(1, (int)$p['stock']);
$qty = min(99, min($qty, $maxQty));

$upd = $pdo->prepare("UPDATE cart_items SET quantity = :q WHERE user_id = :uid AND product_id = :pid");
$upd->execute([':q' => $qty, ':uid' => $userId, ':pid' => $productId]);

json_response(200, ['message' => 'Cart updated.']);
