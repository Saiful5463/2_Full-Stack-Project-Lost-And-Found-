<?php
// /Lost and found/api/add_item.php
declare(strict_types=1);
require __DIR__ . '/../lib/db.php';

// must be logged in
if (!current_user()) {
  header('Location: ../login.html?error=login_required');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }

// ---- normalize & validate type ('lost' | 'found') ----
$type = strtolower(trim($_POST['type'] ?? ''));
if ($type !== 'lost' && $type !== 'found') {
  // best-effort inference from referrer, otherwise default to 'lost'
  $ref = $_SERVER['HTTP_REFERER'] ?? '';
  if (stripos($ref, 'found.html') !== false) $type = 'found';
  else $type = 'lost';
}

$title       = mb_substr(trim($_POST['title'] ?? ''), 0, 150);
$description = trim($_POST['description'] ?? ''); // TEXT is fine
$location    = mb_substr(trim($_POST['location'] ?? ''), 0, 150);
$contact     = mb_substr(trim($_POST['contact'] ?? ''), 0, 100);

if ($title === '') {
  header('Location: ../' . $type . '.html?error=title_required');
  exit;
}

// ---- file (optional) ----
// accept either 'image' or legacy 'itemImage'
$file = $_FILES['image'] ?? ($_FILES['itemImage'] ?? null);
$imagePath = null;

if ($file && !empty($file['name'])) {
  $uploadsDir = __DIR__ . '/../uploads';
  if (!is_dir($uploadsDir)) { mkdir($uploadsDir, 0755, true); }

  // handle php.ini limits explicitly
  if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
    header('Location: ../' . $type . '.html?error=file_too_large_server'); exit;
  }

  if ($file['error'] === UPLOAD_ERR_OK) {
    // app-level size limit
    if ($file['size'] > 5 * 1024 * 1024) { // 5 MB
      header('Location: ../' . $type . '.html?error=file_too_large'); exit;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $ext = match ($mime) {
      'image/jpeg' => 'jpg',
      'image/png'  => 'png',
      'image/webp' => 'webp',
      default => null
    };
    if (!$ext) { header('Location: ../' . $type . '.html?error=bad_file_type'); exit; }

    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $uploadsDir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
      header('Location: ../' . $type . '.html?error=upload_fail'); exit;
    }
    $imagePath = 'uploads/' . $name;
  } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {
    header('Location: ../' . $type . '.html?error=upload_error'); exit;
  }
}

// ---- save ----
$stmt = $pdo->prepare(
  'INSERT INTO items (user_id,type,title,description,location,contact,image_path)
    VALUES (?,?,?,?,?,?,?)'
);
$stmt->execute([
  current_user()['id'],
  $type,
  $title,
  $description ?: null,
  $location ?: null,
  $contact ?: null,
  $imagePath
]);

// back to the correct section on the homepage
header('Location: ../index.html#' . $type);
exit;
