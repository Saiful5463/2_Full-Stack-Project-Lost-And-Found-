<?php
declare(strict_types=1);
require __DIR__ . '/../lib/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password']   ?? '';

$stmt = $pdo->prepare('SELECT id,name,email,password_hash FROM users WHERE email=?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($pass, $user['password_hash'])) {
  $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
  header('Location: ../index.html?success=logged_in');
  exit;
}
header('Location: ../login.html?error=bad_creds');
exit;
