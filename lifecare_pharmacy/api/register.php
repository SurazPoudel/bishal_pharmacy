<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/flash.php';

session_start();

$full_name = trim((string)($_POST['full_name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$phone = trim((string)($_POST['phone'] ?? ''));
$address = trim((string)($_POST['address'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$confirm = (string)($_POST['confirm_password'] ?? '');

if ($full_name === '' || $email === '' || $password === '') {
    set_flash('error', 'Please fill in required fields.');
    header('Location: ../account.php');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Invalid email address.');
    header('Location: ../account.php');
    exit;
}
if ($password !== $confirm) {
    set_flash('error', 'Passwords do not match.');
    header('Location: ../account.php');
    exit;
}
if (strlen($password) < 6) {
    set_flash('error', 'Password must be at least 6 characters.');
    header('Location: ../account.php');
    exit;
}

try {
    $exists = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
    $exists->execute([':email' => $email]);
    if ($exists->fetch()) {
        set_flash('error', 'Email is already registered. Please login.');
        header('Location: ../account.php');
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, address, password_hash)
                           VALUES (:n, :e, :p, :a, :h)");
    $stmt->execute([
        ':n' => $full_name,
        ':e' => $email,
        ':p' => $phone !== '' ? $phone : null,
        ':a' => $address !== '' ? $address : null,
        ':h' => $hash,
    ]);

    $_SESSION['user_id'] = (int)$pdo->lastInsertId();
    set_flash('success', 'Account created. You are now logged in.');
    header('Location: ../account.php');
    exit;

} catch (Throwable $e) {
    set_flash('error', 'Registration failed. Try again.');
    header('Location: ../account.php');
    exit;
}
