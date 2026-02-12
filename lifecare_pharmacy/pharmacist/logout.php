<?php
session_start();
unset($_SESSION['pharmacist_id']);
session_destroy();
header('Location: login.php');
exit;
