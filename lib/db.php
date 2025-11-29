<?php
// lib/db.php
declare(strict_types=1);
session_start();

// CHANGE these if needed
$DB_HOST = 'localhost';
$DB_NAME = 'lostfound';
$DB_USER = 'root';
$DB_PASS = ''; // set your MySQL password here

try {
  $pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
    $DB_USER, $DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (Throwable $e) {
  http_response_code(500);
  exit('Database connection failed.');
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
  if (!current_user()) {
    header('Location: /Lost%20and%20found/login.html?error=login_required');
    exit;
  }
}
