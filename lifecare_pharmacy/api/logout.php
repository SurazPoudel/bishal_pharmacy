<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/flash.php';
session_start();

unset($_SESSION['user_id']);
set_flash('success', 'Logged out.');
header('Location: ../index.php');
exit;
