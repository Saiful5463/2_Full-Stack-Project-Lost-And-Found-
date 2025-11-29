<?php
// /lostfound/api/items.php
declare(strict_types=1);
require __DIR__ . '/../lib/db.php';

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0'); // prevent notices from breaking JSON

try {
  $type = $_GET['type'] ?? 'lost';
  $type = in_array($type, ['lost','found'], true) ? $type : 'lost';

  $limit = (int)($_GET['limit'] ?? 50);
  if ($limit < 1)   $limit = 50;
  if ($limit > 100) $limit = 100;

  $q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
  if (function_exists('mb_strlen') && mb_strlen($q) > 80) {
    $q = mb_substr($q, 0, 80);
  } else {
    $q = substr($q, 0, 80);
  }

  if ($q === '') {
    $sql = "SELECT id,type,title,description,location,contact,image_path,created_at
            FROM items
            WHERE type=?
            ORDER BY created_at DESC
            LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $type, PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
  } else {
    // escape wildcards so user input is safe in LIKE
    $like = '%' . str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], $q) . '%';
    $sql = "SELECT id,type,title,description,location,contact,image_path,created_at
            FROM items
            WHERE type=?
              AND (
                title       LIKE ? ESCAPE '\\' OR
                description LIKE ? ESCAPE '\\' OR
                location    LIKE ? ESCAPE '\\' OR
                contact     LIKE ? ESCAPE '\\'
              )
            ORDER BY created_at DESC
            LIMIT ?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $type, PDO::PARAM_STR);
    $stmt->bindValue(2, $like, PDO::PARAM_STR);
    $stmt->bindValue(3, $like, PDO::PARAM_STR);
    $stmt->bindValue(4, $like, PDO::PARAM_STR);
    $stmt->bindValue(5, $like, PDO::PARAM_STR);
    $stmt->bindValue(6, $limit, PDO::PARAM_INT);
  }

  $stmt->execute();
  echo json_encode(['ok' => true, 'items' => $stmt->fetchAll()], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'server', 'message' => $e->getMessage()]);
}
