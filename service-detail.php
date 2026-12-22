<?php
$requestedId = $_GET['id'] ?? '';
if (is_string($requestedId) && preg_match('/^[a-z][a-z0-9-]*$/', $requestedId)) {
    require __DIR__ . '/service-json-detail.php';
    exit;
}

require_once 'db.php';
session_start();

$currentUserId = null;
if (!empty($_SESSION['user_id'])) {
    $currentUserId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $currentUserId = (int)$_SESSION['user']['id'];
}
$isLogged = $currentUserId !== null;

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('HTTP/1.0 404 Not Found');
    echo 'Услуга не найдена.';
    exit;
}

$sql = "SELECT
            p.id,
            p.name,
            p.short_description,
            p.description,
            p.price,
            p.alias,
            c.name AS category_name
        FROM product AS p
        LEFT JOIN categories AS c ON p.category_id = c.id
        WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$service) {
    header('HTTP/1.0 404 Not Found');
    echo 'Услуга не найдена.';
    exit;
}

$imgSrc = demo_image_for_product($service['alias']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?> - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-logged="<?php echo $isLogged ? '1' : '0'; ?>">

<?php include 'header.php'; ?>

<button class="cart-fab" id="cart_button" type="button">
    <span class="cart-fab__icon">
        <i class="fas fa-shopping-cart"></i>
    </span>
    <span class="cart-fab__badge" id="cart_count">0</span>
</button>

<div class="cart-drawer" id="cart_popup">
    <div class="cart-drawer__panel">
        <div class="cart-drawer__header">
            <h2>Моя корзина</h2>
            <button class="cart-drawer__close" id="cart_close">✖</button>
        </div>
        <div class="cart-drawer__body" id="cart_items_container">
        </div>
        <div class="cart-drawer__footer">
            <div class="cart-drawer__total-row">
                <span>Итого:</span>
                <strong id="cart_total">0 ₽</strong>
            </div>
            <a href="cart.php" class="btn-primary cart-drawer__checkout-btn">
                Перейти в корзину
            </a>
        </div>
    </div>
</div>

<main class="main-content">
    <div class="main-container">
        <section class="content">
            <h1 class="content-title">
                <?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?>
            </h1>

            <div class="service-detail">
                <?php if ($imgSrc !== ''): ?>
                    <div class="service-image-container">
                        <img src="<?php echo $imgSrc; ?>"
                             alt="<?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?>"
                             class="service-detail-image">
                    </div>
                <?php endif; ?>

                <div class="service-info">
                    <?php if ($service['price'] !== null): ?>
                        <div class="service-price-tag">
                            <div>Стоимость услуги:</div>
                            <div class="price">
                                от <?php echo number_format($service['price'], 2, '.', ' '); ?> ₽
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($service['short_description'])): ?>
                        <p class="service-brief">
                            <?php echo nl2br(htmlspecialchars($service['short_description'], ENT_QUOTES, 'UTF-8')); ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($service['description'])): ?>
                        <div class="service-full-description">
                            <?php echo nl2br(htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="service-actions">
                        <?php if ($isLogged): ?>
                            <button
                                class="btn-secondary add-to-cart"
                                data-id="<?php echo (int)$service['id']; ?>"
                                data-name="<?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                data-price="<?php echo (float)($service['price'] ?? 0); ?>"
                                data-image="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'); ?>"
                            >
                                Добавить в корзину
                            </button>
                        <?php else: ?>
                            <a href="login.php" class="btn-secondary">
                                Войдите, чтобы добавить в корзину
                            </a>
                        <?php endif; ?>

                        <a href="catalog.php" class="btn-primary">
                            Вернуться в каталог
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> Гестион — учебный проект.</p>
    <p>
        <a href="#" onclick="openPrivacy(); return false;">Политика конфиденциальности</a>
        &nbsp;|&nbsp;
        <a href="privacy-policy.txt" download>Скачать политику</a>
    </p>
</footer>

<script src="cart.js"></script>
<script>
function openPrivacy() {
    window.open(
        'privacy-policy.php',
        'privacy_window',
        'width=900,height=600,resizable=1,scrollbars=1'
    );
}
</script>
</body>
</html>
