<?php
require_once 'db.php';
session_start();

$userId = null;
if (isset($_SESSION['user_id'])) {
    $userId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $userId = (int)$_SESSION['user']['id'];
}

header('Content-Type: application/json; charset=utf-8');

if (!$userId) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'not_logged']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || !isset($data['items']) || !is_array($data['items'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'bad_payload']);
    exit;
}

$items = $data['items'];

mysqli_begin_transaction($conn);

try {

    $stmtDel = mysqli_prepare($conn, "DELETE FROM cart_items WHERE user_id = ?");
    mysqli_stmt_bind_param($stmtDel, 'i', $userId);
    mysqli_stmt_execute($stmtDel);
    mysqli_stmt_close($stmtDel);

    if (!empty($items)) {
        $stmtIns = mysqli_prepare(
            $conn,
            "INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)"
        );

        foreach ($items as $item) {
            $productId = isset($item['id']) ? (int)$item['id'] : 0;
            $qty       = isset($item['quantity']) ? (int)$item['quantity'] : 1;

            if ($productId <= 0) {
                continue;
            }
            if ($qty <= 0) {
                $qty = 1;
            }

            mysqli_stmt_bind_param($stmtIns, 'iii', $userId, $productId, $qty);
            mysqli_stmt_execute($stmtIns);
        }

        mysqli_stmt_close($stmtIns);
    }

    mysqli_commit($conn);
    echo json_encode(['ok' => true]);

} catch (Throwable $e) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode([
        'ok'    => false,
        'error' => 'db',

        'msg'   => $e->getMessage()
    ]);
}
