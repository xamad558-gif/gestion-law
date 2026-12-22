<?php
require_once 'db.php';
session_start();

header('Content-Type: application/json; charset=utf-8');

// detect user
$userId = null;
if (isset($_SESSION['user_id'])) {
    $userId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $userId = (int)$_SESSION['user']['id'];
}

if (!$userId) {
    echo json_encode(['ok' => true, 'count' => 0]);
    exit;
}

$sql = "SELECT SUM(quantity) AS cnt FROM cart_items WHERE user_id = {$userId}";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
$count = (int)($row['cnt'] ?? 0);

echo json_encode(['ok' => true, 'count' => $count]);
