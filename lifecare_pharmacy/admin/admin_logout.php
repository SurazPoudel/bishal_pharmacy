<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/flash.php';
session_start();
unset($_SESSION['admin_id']);
set_flash('success', 'Admin logged out.');
header('Location: login.php');
exit;
