<?php

require_once 'db.php';
session_start();

$currentUserId = null;

if (isset($_SESSION['user_id'])) {
    $currentUserId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $currentUserId = (int)$_SESSION['user']['id'];
}

function cart_json_response(array $payload)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($currentUserId === null) {

    if (isset($_GET['action']) || isset($_POST['action'])) {
        cart_json_response([
            'ok'    => false,
            'error' => 'not_logged_in',
        ]);
    }

    header('Location: login.php');
    exit;
}

function cart_get_data(mysqli $conn, int $userId): array
{
    $items = [];
    $total = 0.0;
    $count = 0;

    $sql = "
        SELECT
            ci.product_id,
            ci.quantity,
            p.name,
            p.price,
            p.alias
        FROM cart_items AS ci
        JOIN product AS p ON p.id = ci.product_id
        WHERE ci.user_id = ?
    ";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($row = $res->fetch_assoc()) {
            $productId   = (int)$row['product_id'];
            $qty         = (int)$row['quantity'];
            $price       = (float)$row['price'];
            $subtotal    = $price * $qty;

            $imagePath = demo_image_for_product($row['alias']);
            $imageUrl = $imagePath;

            $items[] = [
                'product_id' => $productId,
                'name'       => $row['name'],
                'price'      => $price,
                'quantity'   => $qty,
                'subtotal'   => $subtotal,
                'image'      => $imagePath,
                'image_url'  => $imageUrl,
            ];

            $total += $subtotal;
            $count += $qty;
        }

        $stmt->close();
    }

    return [
        'items' => $items,
        'total' => $total,
        'count' => $count,
    ];
}

function cart_add_item(mysqli $conn, int $userId, int $productId): void
{
    if ($productId <= 0) {
        return;
    }

    $sql = "SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $qty = (int)$row['quantity'] + 1;
            $stmt->close();

            $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
            if ($upd) {
                $upd->bind_param('iii', $qty, $userId, $productId);
                $upd->execute();
                $upd->close();
            }
        } else {
            $stmt->close();
            $ins = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)");
            if ($ins) {
                $ins->bind_param('ii', $userId, $productId);
                $ins->execute();
                $ins->close();
            }
        }
    }
}

function cart_remove_one(mysqli $conn, int $userId, int $productId): void
{
    if ($productId <= 0) {
        return;
    }

    $sql = "SELECT quantity FROM cart_items WHERE user_id = ? AND product_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('ii', $userId, $productId);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $qty = (int)$row['quantity'];
            $stmt->close();

            if ($qty > 1) {
                $qty--;
                $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                if ($upd) {
                    $upd->bind_param('iii', $qty, $userId, $productId);
                    $upd->execute();
                    $upd->close();
                }
            } else {
                $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                if ($del) {
                    $del->bind_param('ii', $userId, $productId);
                    $del->execute();
                    $del->close();
                }
            }
        } else {
            $stmt->close();
        }
    }
}

function cart_clear(mysqli $conn, int $userId): void
{
    $sql = "DELETE FROM cart_items WHERE user_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $stmt->close();
    }
}

$action = $_GET['action'] ?? $_POST['action'] ?? null;

if ($action !== null && $action !== '') {
    $action    = trim($action);
    $productId = (int)($_POST['product_id'] ?? $_GET['product_id'] ?? 0);

    if ($action === 'add') {
        cart_add_item($conn, $currentUserId, $productId);
        $cart = cart_get_data($conn, $currentUserId);
        cart_json_response([
            'ok'    => true,
            'items' => $cart['items'],
            'total' => $cart['total'],
            'count' => $cart['count'],
        ]);
    }

    if ($action === 'remove') {
        cart_remove_one($conn, $currentUserId, $productId);
        $cart = cart_get_data($conn, $currentUserId);
        cart_json_response([
            'ok'    => true,
            'items' => $cart['items'],
            'total' => $cart['total'],
            'count' => $cart['count'],
        ]);
    }

    if ($action === 'clear') {
        cart_clear($conn, $currentUserId);
        $cart = cart_get_data($conn, $currentUserId);
        cart_json_response([
            'ok'    => true,
            'items' => $cart['items'],
            'total' => $cart['total'],
            'count' => $cart['count'],
        ]);
    }

    $cart = cart_get_data($conn, $currentUserId);
    cart_json_response([
        'ok'    => true,
        'items' => $cart['items'],
        'total' => $cart['total'],
        'count' => $cart['count'],
    ]);
}

$cartData = cart_get_data($conn, $currentUserId);
$items    = $cartData['items'];
$total    = $cartData['total'];
$count    = $cartData['count'];

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моя корзина - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-logged="1">
<?php include 'header.php'; ?>

<div class="main-container">
    <aside class="sidebar">
        <nav class="sidebar-menu">
            <a href="practice-areas.php" class="sidebar-item">Области практики</a>
            <a href="team.php" class="sidebar-item">Наша команда</a>
            <a href="history.php" class="sidebar-item">История компании</a>
            <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
            <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
        </nav>
    </aside>

    <main class="content">
        <h1 class="content-title">Моя корзина</h1>

        <?php if ($count === 0): ?>
            <p>Ваша корзина пуста.</p>
        <?php else: ?>
            <p class="services-count">
                В корзине товаров: <strong><?php echo (int)$count; ?></strong>
            </p>

            <div id="cart_items_container">
                <?php foreach ($items as $item): ?>
                    <?php
                        $imgSrc = $item['image'];
                    ?>
                    <div class="cart-line" data-id="<?php echo (int)$item['product_id']; ?>">
                        <div class="cart-line__thumb">
                            <img src="<?php echo $imgSrc; ?>"
                                 alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="cart-line__info">
                            <div class="cart-line__top">
                                <div class="cart-line__name">
                                    <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                                <button class="cart-line__remove"
                                        type="button"
                                        data-id="<?php echo (int)$item['product_id']; ?>">
                                    &times;
                                </button>
                            </div>
                            <div class="cart-line__bottom">
                                <div class="cart-line__qty-controls">
                                    <button class="cart-line__btn cart-line__btn--minus"
                                            type="button"
                                            data-id="<?php echo (int)$item['product_id']; ?>">
                                        −
                                    </button>
                                    <span class="cart-line__qty">
                                        <?php echo (int)$item['quantity']; ?>
                                    </span>
                                    <button class="cart-line__btn cart-line__btn--plus"
                                            type="button"
                                            data-id="<?php echo (int)$item['product_id']; ?>">
                                        +
                                    </button>
                                </div>
                                <span class="cart-line__price">
                                    <?php echo number_format($item['price'], 2, '.', ' '); ?> ₽ за услугу
                                </span>
                                <span class="cart-line__subtotal">
                                    <?php echo number_format($item['subtotal'], 2, '.', ' '); ?> ₽
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-drawer__total-row" style="margin-top: 20px;">
                <span>Итого:</span>
                <strong id="cart_total">
                    <?php echo number_format($total, 2, '.', ' '); ?> ₽
                </strong>
            </div>

            <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                <button type="button" class="btn-secondary" id="cart_clear_btn">
                    Очистить корзину
                </button>
                <a href="appointment.php" class="btn-primary">
                    Оформить консультацию
                </a>
            </div>
        <?php endif; ?>
    </main>
</div>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
    <p>
        <a href="#" onclick="openPrivacy(); return false;">Политика конфиденциальности</a>
        &nbsp;|&nbsp;
        <a href="privacy-policy.txt" download>Скачать политику</a>
    </p>
</footer>

<script>
function openPrivacy() {
    window.open(
        'privacy-policy.php',
        'privacy_window',
        'width=900,height=600,resizable=1,scrollbars=1'
    );
}
</script>

<script src="cart.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function () {
    var clearBtn = document.getElementById('cart_clear_btn');
    if (!clearBtn) return;

    clearBtn.addEventListener('click', function () {
        if (!confirm('Очистить корзину?')) return;

        fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: 'action=clear'
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.ok) {

                    window.location.reload();
                }
            })
            .catch(function (err) {
                console.error('clear cart error', err);
            });
    });
});
</script>
</body>
</html>
