<?php
require_once 'db.php';
session_start();

// detect user
$userId = null;
if (isset($_SESSION['user_id'])) {
    $userId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $userId = (int)$_SESSION['user']['id'];
}

// detect if request is AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!$userId) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'not_logged']);
    } else {
        header("Location: login.php?msg=login_required");
    }
    exit;
}

$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
if ($productId <= 0) {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'bad_product']);
    } else {
        header("Location: cart.php?deleted=0");
    }
    exit;
}

$sql  = "DELETE FROM cart_items WHERE user_id = ? AND product_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ii', $userId, $productId);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($isAjax) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true]);
} else {
    header("Location: cart.php?deleted=1");
}
exit;
