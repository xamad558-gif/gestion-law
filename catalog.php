<?php
require_once 'db.php';
session_start();

$currentUserId = null;
if (!empty($_SESSION['user_id'])) {
    $currentUserId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $currentUserId = (int)$_SESSION['user']['id'];
}
$isLogged = $currentUserId !== null;

$sql = "SELECT
            p.id,
            p.name,
            p.short_description,
            p.price,
            p.alias,
            c.name AS category_name
        FROM product AS p
        LEFT JOIN categories AS c ON p.category_id = c.id
        WHERE p.available = 1
        ORDER BY c.name ASC, p.name ASC";

$result = mysqli_query($conn, $sql);

$services = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $category = trim($row['category_name'] ?? '');
        if ($category === '') {
            $category = 'Прочие услуги';
        }
        $row['category'] = $category;
        $services[] = $row;
    }
}
$totalServices = count($services);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог услуг - Гестион</title>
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
            <h1 class="content-title">Наши услуги</h1>

            <?php if ($totalServices === 0): ?>
                <p>Пока нет доступных услуг.</p>
            <?php else: ?>

                <p class="services-count">
                    Всего доступных услуг: <?php echo (int)$totalServices; ?>
                </p>

                <?php
                $currentCategory = null;
                $sectionOpened   = false;

                foreach ($services as $row):
                    $cat = $row['category'];

                    $imgSrc = demo_image_for_product($row['alias']);

                    if ($currentCategory !== $cat) {
                        if ($sectionOpened) {
                            echo '</div></section>';
                        }

                        $currentCategory = $cat;
                        $sectionOpened   = true;
                        ?>
                        <section class="category-section">
                            <h2 class="category-title">
                                <?php echo htmlspecialchars($currentCategory, ENT_QUOTES, 'UTF-8'); ?>
                            </h2>
                            <div class="catalog-grid">
                        <?php
                    }
                    ?>

                    <article class="service-item">
                        <?php if ($imgSrc !== ''): ?>
                            <img loading="lazy" src="<?php echo $imgSrc; ?>"
                                 alt="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                 class="service-image">
                        <?php endif; ?>

                        <div class="service-content">
                            <h3 class="service-name">
                                <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <?php if ($row['price'] !== null): ?>
                                <p class="service-price">
                                    от <?php echo number_format($row['price'], 2, '.', ' '); ?> ₽
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($row['short_description'])): ?>
                                <p>
                                    <?php echo nl2br(htmlspecialchars($row['short_description'], ENT_QUOTES, 'UTF-8')); ?>
                                </p>
                            <?php endif; ?>

                            <div style="display:flex; gap:10px; margin-top:10px; flex-wrap:wrap;">
                                <a href="service-detail.php?id=<?php echo (int)$row['id']; ?>"
                                   class="service-link">
                                    Подробнее
                                </a>

                                <?php if ($isLogged): ?>
                                    <button
                                        class="btn-secondary add-to-cart"
                                        data-id="<?php echo (int)$row['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-price="<?php echo (float)($row['price'] ?? 0); ?>"
                                        data-image="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'); ?>"
                                    >
                                        В корзину
                                    </button>
                                <?php else: ?>
                                    <a href="login.php" class="btn-secondary">
                                        Войдите, чтобы добавить в корзину
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>

                <?php endforeach; ?>

                <?php
                if ($sectionOpened) {
                    echo '</div></section>';
                }
                ?>

            <?php endif; ?>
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
