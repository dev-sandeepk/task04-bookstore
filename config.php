<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$conn = mysqli_connect('localhost', 'root', '', 'task4_bookstore');
if (!$conn) die('DB Connection failed: ' . mysqli_connect_error());
mysqli_set_charset($conn, 'utf8mb4');

function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
function requireLogin() { if (!isset($_SESSION['uid'])) { header('Location: login.php'); exit; } }
function requireAdmin() { requireLogin(); if ($_SESSION['role'] !== 'admin') { header('Location: dashboard.php'); exit; } }
