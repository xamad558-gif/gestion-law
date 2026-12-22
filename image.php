<?php
// The educational version never serves unverified image BLOBs from the database.
require_once __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Image not found');
}

$stmt = $conn->prepare('SELECT alias FROM product WHERE id = ? AND available = 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) {
    http_response_code(404);
    exit('Image not found');
}
$path = __DIR__ . '/' . demo_image_for_product($row['alias']);
header('Content-Type: image/webp');
header('Content-Length: ' . filesize($path));
readfile($path);
