<?php
session_start();
$server = "localhost"; $user = "root"; $pass = ""; $db = "mobilya";
$baglan = new mysqli($server, $user, $pass, $db);
$baglan->set_charset("utf8mb4");

if ($baglan->connect_error) die("Bağlantı hatası: " . $baglan->connect_error);

function adminGirisKontrol() {
    if (!isset($_SESSION['admin_id'])) { header("Location: admin/index.php"); exit(); }
}

// Backwards compatibility for password_verify (rare)
if (!function_exists('password_verify')) { function password_verify($pass, $hash) { return password_verify($pass, $hash); } }
?>