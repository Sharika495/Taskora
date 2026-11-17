<?php
// Sends visitors to the right page.
session_start();
header("Location: " . (isset($_SESSION['user_id']) ? "dashboard.php" : "login.php"));
exit;
