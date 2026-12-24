<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=blog;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function require_login() {
    if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Invalid request');
}