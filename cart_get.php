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
    echo json_encode([
        'ok'          => true,
        'items'       => [],
        'total_sum'   => 0,
        'total_count' => 0
    ]);
    exit;
}

$sql = "
    SELECT
        ci.product_id,
        ci.quantity,
        p.name,
        p.price,
        p.alias
    FROM cart_items AS ci
    JOIN product AS p ON p.id = ci.product_id
    WHERE ci.user_id = {$userId}
";
$res = mysqli_query($conn, $sql);

$items       = [];
$totalSum    = 0;
$totalCount  = 0;

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $price   = (float)$row['price'];
        $qty     = (int)$row['quantity'];
        $sumLine = $price * $qty;

        $items[] = [
            'product_id' => (int)$row['product_id'],
            'name'       => $row['name'],
            'price'      => $price,
            'quantity'   => $qty,
            'image'      => demo_image_for_product($row['alias']),
            'sum'        => $sumLine
        ];

        $totalSum   += $sumLine;
        $totalCount += $qty;
    }
}

echo json_encode([
    'ok'          => true,
    'items'       => $items,
    'total_sum'   => $totalSum,
    'total_count' => $totalCount
]);
