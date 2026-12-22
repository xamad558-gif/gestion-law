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
    echo json_encode(['ok' => false, 'error' => 'not_logged']);
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
if ($productId <= 0) {
    echo json_encode(['ok' => false, 'error' => 'bad_product']);
    exit;
}

// check if exists
$sql  = "SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $userId, $productId);
mysqli_stmt_execute($stmt);
$res  = mysqli_stmt_get_result($stmt);
$row  = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if ($row) {
    $newQty = $row['quantity'] + 1;
    $sqlUpd = "UPDATE cart_items SET quantity = ? WHERE id = ?";
    $stmt2  = mysqli_prepare($conn, $sqlUpd);
    mysqli_stmt_bind_param($stmt2, 'ii', $newQty, $row['id']);
    mysqli_stmt_execute($stmt2);
    mysqli_stmt_close($stmt2);
} else {
    $sqlIns = "INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)";
    $stmt3  = mysqli_prepare($conn, $sqlIns);
    mysqli_stmt_bind_param($stmt3, 'ii', $userId, $productId);
    mysqli_stmt_execute($stmt3);
    mysqli_stmt_close($stmt3);
}

echo json_encode(['ok' => true]);
