<?php
// Every private page starts with this file.
// It starts the session, checks you are logged in, and connects to the database.
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . "/../config/db.php";

$uid = (int) $_SESSION["user_id"];

// Short helper: makes text safe to show on a page.
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}
