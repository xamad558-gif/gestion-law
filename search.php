<?php
// search.php
mb_internal_encoding('UTF-8');

require_once __DIR__ . '/db.php';
session_start();

$currentUserId = null;
if (isset($_SESSION['user_id'])) {
    $currentUserId = (int)$_SESSION['user_id'];
} elseif (!empty($_SESSION['user']['id'])) {
    $currentUserId = (int)$_SESSION['user']['id'];
}
$isLogged = $currentUserId !== null;

$query = '';
if (isset($_GET['q'])) {
    $query = trim($_GET['q']);
} elseif (isset($_POST['search_q'])) {
    $query = trim($_POST['search_q']);
}

$results    = [];
$totalFound = 0;
$error      = '';

if ($query !== '') {
    $normQuery = mb_strtolower($query);
    $len       = mb_strlen($normQuery);

    if ($len === 1) {

        $first = mb_substr($normQuery, 0, 1);
        $first = mysqli_real_escape_string($conn, $first);

        $sql = "
            SELECT
                p.id,
                p.name,
                p.short_description,
                p.price,
                p.alias,
                c.name AS category_name
            FROM product p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.available = 1
              AND LOWER(LEFT(p.name, 1)) = '{$first}'
            ORDER BY c.name ASC, p.name ASC
        ";
    } else {

        $esc = mysqli_real_escape_string($conn, $normQuery);

        $sql = "
            SELECT
                p.id,
                p.name,
                p.short_description,
                p.price,
                p.alias,
                c.name AS category_name
            FROM product p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.available = 1
              AND (
                    LOWER(p.name)              LIKE '%{$esc}%'
                 OR LOWER(p.short_description) LIKE '%{$esc}%'
                 OR LOWER(c.name)              LIKE '%{$esc}%'
              )
            ORDER BY c.name ASC, p.name ASC
        ";
    }

    $res = mysqli_query($conn, $sql);
    if ($res === false) {
        $error = 'Ошибка поиска: ' . mysqli_error($conn);
    } else {
        while ($row = mysqli_fetch_assoc($res)) {
            $results[] = $row;
        }
        $totalFound = count($results);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результаты поиска - Гестион</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body
    data-logged="<?php echo $isLogged ? '1' : '0'; ?>"
    data-user-id="<?php echo $currentUserId ? (int)$currentUserId : 0; ?>"
>
    <!-- Header / меню / форма поиска -->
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
                <!-- заполняется через cart.js -->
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

    <div class="main-container">
        <main class="content">
            <h1 class="content-title">Поиск услуг</h1>

            <?php if ($query === ''): ?>
                <p class="content-text">
                    Введите запрос в строке поиска вверху страницы и нажмите «Найти».
                </p>
            <?php else: ?>
                <p class="content-text">
                    По запросу
                    «<strong><?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?></strong>»
                    найдено <?php echo (int)$totalFound; ?> услуг(и).
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert-error">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <div class="search-overlay<?php echo ($query !== '' ? ' search-overlay--visible' : ''); ?>">
        <div class="search-modal">
            <div class="search-modal__header">
                <h2>Результаты поиска</h2>
                <button class="search-modal__close" id="search_close">✖</button>
            </div>
            <div class="search-modal__body">
                <?php if ($query === ''): ?>
                    <p>Введите запрос в строке поиска.</p>
                <?php elseif ($error): ?>
                    <p>Произошла ошибка при выполнении поиска.</p>
                <?php elseif ($totalFound === 0): ?>
                    <p>
                        По запросу
                        «<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>»
                        ничего не найдено.
                    </p>
                <?php else: ?>
                    <p class="services-count" style="margin-top:0;">
                        Найдено услуг: <?php echo (int)$totalFound; ?>
                        по запросу «<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>».
                    </p>

                    <div class="search-results-grid">
                        <?php foreach ($results as $row): ?>
                            <?php
                                $productId = (int)$row['id'];

                                $imgSrc = demo_image_for_product($row['alias']);
                            ?>
                            <article class="service-item search-result-item">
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
                                        <a href="service-detail.php?id=<?php echo $productId; ?>"
                                           class="service-link">
                                            Подробнее
                                        </a>

                                        <?php if ($isLogged): ?>
                                            <button
                                                class="btn-secondary add-to-cart"
                                                type="button"
                                                data-id="<?php echo $productId; ?>"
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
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

        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.querySelector('.search-overlay');
            const closeBtn = document.getElementById('search_close');

            if (!overlay) return;

            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    overlay.classList.remove('search-overlay--visible');
                });
            }

            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) {
                    overlay.classList.remove('search-overlay--visible');
                }
            });
        });
    </script>
</body>
</html>
