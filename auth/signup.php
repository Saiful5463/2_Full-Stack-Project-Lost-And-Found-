<?php
declare(strict_types=1);
require __DIR__ . '/../lib/db.php';

// (Debug while setting up; remove later)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// If someone opens this file via GET, bounce back to the signup page
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  header('Location: ' . dirname($_SERVER['SCRIPT_NAME'], 1) . '/../signup.html');
  exit;
}

// Build a base path like "/Lost and found (2)" automatically
$base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/\\');
if ($base === '/') $base = '';

// Read inputs
$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password']   ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
  header('Location: ' . $base . '/signup.html?error=invalid_input');
  exit;
}

try {
  $stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
  $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);

  // Go to login page after successful signup (do not auto-login)
  header('Location: ' . $base . '/login.html?signup=ok');
  exit;

} catch (PDOException $e) {
  // Likely a duplicate email; log it and return to signup with a message
  error_log('Signup error: ' . $e->getMessage());
  header('Location: ' . $base . '/signup.html?error=email_in_use');
  exit;
}
