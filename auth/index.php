<?php
require __DIR__ . '/lib/db.php'; // starts session
$me = current_user();

// Fetch LOST items
$lost = $pdo->query("SELECT * FROM items WHERE type='lost' ORDER BY created_at DESC")->fetchAll();
?>
