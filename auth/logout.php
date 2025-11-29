<?php
declare(strict_types=1);
require __DIR__ . '/../lib/db.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
  $p = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// redirect to login page next to the auth/ folder
header('Location: ../login.html');  // or: ../login.html?success=logged_out
exit;

