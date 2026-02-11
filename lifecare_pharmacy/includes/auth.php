<?php
declare(strict_types=1);

function ensure_session(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
}

function current_user_id(): ?int {
    ensure_session();
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function current_admin_id(): ?int {
    ensure_session();
    return isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null;
}

function require_login(): void {
    if (!current_user_id()) {
        header('Location: account.php?next=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function require_admin(): void {
    if (!current_admin_id()) {
        header('Location: login.php');
        exit;
    }
}
