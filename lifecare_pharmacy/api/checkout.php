<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/flash.php';

ensure_session();
$userId = current_user_id();
if (!$userId) {
    set_flash('error', 'Please login.');
    header('Location: ../account.php');
    exit;
}

$delivery = trim((string)($_POST['delivery_address'] ?? ''));
$payment = trim((string)($_POST['payment_method'] ?? 'COD'));
$allowedPayments = ['COD', 'Card', 'eSewa'];
if (!in_array($payment, $allowedPayments, true)) $payment = 'COD';

if ($delivery === '') {
    set_flash('error', 'Delivery address is required.');
    header('Location: ../cart.php');
    exit;
}

$itemsStmt = $pdo->prepare("SELECT ci.product_id, ci.quantity, p.price, p.stock, p.is_active
                            FROM cart_items ci
                            JOIN products p ON p.product_id = ci.product_id
                            WHERE ci.user_id = :uid
                            FOR UPDATE");
$pdo->beginTransaction();
try {
    $itemsStmt->execute([':uid' => $userId]);
    $items = $itemsStmt->fetchAll();
    if (!$items) {
        $pdo->rollBack();
        set_flash('error', 'Your cart is empty.');
        header('Location: ../cart.php');
        exit;
    }

    $total = 0.0;
    foreach ($items as $it) {
        if ((int)$it['is_active'] !== 1) throw new RuntimeException('Product inactive');
        if ((int)$it['stock'] < (int)$it['quantity']) throw new RuntimeException('Insufficient stock');
        $total += ((float)$it['price'] * (int)$it['quantity']);
    }

    $oStmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_address, payment_method, status)
                            VALUES (:uid, :t, :addr, :pm, 'Pending')");
    $oStmt->execute([':uid' => $userId, ':t' => $total, ':addr' => $delivery, ':pm' => $payment]);
    $orderId = (int)$pdo->lastInsertId();

    $oiStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, unit_price, quantity)
                             VALUES (:oid, :pid, :p, :q)");
    $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - :q WHERE product_id = :pid");

    foreach ($items as $it) {
        $oiStmt->execute([
            ':oid' => $orderId,
            ':pid' => (int)$it['product_id'],
            ':p' => (float)$it['price'],
            ':q' => (int)$it['quantity']
        ]);
        $stockStmt->execute([':q' => (int)$it['quantity'], ':pid' => (int)$it['product_id']]);
    }

    $clear = $pdo->prepare("DELETE FROM cart_items WHERE user_id = :uid");
    $clear->execute([':uid' => $userId]);

    $pdo->commit();
    set_flash('success', 'Order placed successfully. Order #' . $orderId);
    header('Location: ../account.php');
    exit;

} catch (Throwable $e) {
    $pdo->rollBack();
    set_flash('error', 'Checkout failed: ' . $e->getMessage());
    header('Location: ../cart.php');
    exit;
}
