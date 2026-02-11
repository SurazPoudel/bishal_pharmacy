<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';

session_start();

$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$next = trim((string)($_POST['next'] ?? ''));
if ($next === '') $next = '../account.php';

if ($email === '' || $password === '') {
    set_flash('error', 'Enter email and password.');
    header('Location: ../account.php');
    exit;
}

$stmt = $pdo->prepare("SELECT user_id, password_hash FROM users WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, (string)$user['password_hash'])) {
    set_flash('error', 'Invalid login.');
    header('Location: ../account.php');
    exit;
}

$_SESSION['user_id'] = (int)$user['user_id'];
set_flash('success', 'Logged in successfully.');
header('Location: ' . $next);
exit;
