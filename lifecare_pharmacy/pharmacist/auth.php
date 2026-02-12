<?php
declare(strict_types=1);
session_start();

/**
 * Ensure a pharmacist is logged in.
 * If not, redirect to login.php
 */
function ensure_pharmacist(): void {
    if (!isset($_SESSION['pharmacist_id'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Get the current logged-in pharmacist ID
 */
function current_pharmacist_id(): ?int {
    return $_SESSION['pharmacist_id'] ?? null;
}
