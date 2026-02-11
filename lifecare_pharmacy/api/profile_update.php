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

$full_name = trim((string)($_POST['full_name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$address = trim((string)($_POST['address'] ?? ''));

if ($full_name === '') {
    set_flash('error', 'Name cannot be empty.');
    header('Location: ../account.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE users SET full_name = :n, phone = :p, address = :a WHERE user_id = :id");
$stmt->execute([
    ':n' => $full_name,
    ':p' => $phone !== '' ? $phone : null,
    ':a' => $address !== '' ? $address : null,
    ':id' => $userId,
]);

set_flash('success', 'Profile updated.');
header('Location: ../account.php');
exit;
