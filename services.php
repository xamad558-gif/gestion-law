<?php
require_once 'db.php';

// ID услуги из URL
$serviceId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($serviceId <= 0) {
    http_response_code(404);
    die("Некорректный идентификатор услуги.");
}

// --- Получение услуги (безопасно через prepared statement) ---
$stmt = mysqli_prepare($conn, "SELECT * FROM product WHERE id = ? AND available = 1 LIMIT 1");
if (!$stmt) {
    http_response_code(500);
    die("Ошибка подготовки запроса к БД.");
}
mysqli_stmt_bind_param($stmt, 'i', $serviceId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$service) {
    http_response_code(404);
    die("Услуга не найдена.");
}

// --- Свойства услуги ---
$stmtProps = mysqli_prepare(
    $conn,
    "SELECT property_name, property_value, property_price
     FROM product_properties
     WHERE product_id = ?"
);
if (!$stmtProps) {
    http_response_code(500);
    die("Ошибка подготовки запроса свойств: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmtProps, 'i', $serviceId);
mysqli_stmt_execute($stmtProps);
$propsResult = mysqli_stmt_get_result($stmtProps);
mysqli_stmt_close($stmtProps);

// Заголовок страницы
$metaTitle = $service['meta_title'] ?? '';
$pageTitle = $metaTitle !== ''
    ? htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8')
    : htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') . " - Гестион";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $pageTitle; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- тот же файл стилей, что и на остальных страницах -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <?php include 'header.php'; ?>
    <!-- Main Layout -->
    <div class="main-container">
        <!-- Left Sidebar -->
        <aside class="sidebar">
            <nav class="sidebar-menu">

                <a href="practice-areas.php" class="sidebar-item">Области практики</a>
                <a href="team.php" class="sidebar-item">Наша команда</a>
                <a href="history.php" class="sidebar-item">История компании</a>
                <a href="faq.php" class="sidebar-item">Вопросы и ответы</a>
                <a href="appointment.php" class="sidebar-item">Запись на консультацию</a>
            </nav>
        </aside>

        <!-- Content -->
        <main class="content">
            <div class="service-detail-layout">
                <div class="service-detail-image-wrapper">
                    <img src="<?php echo demo_image_for_product($service['alias']); ?>"
                         alt="<?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?>"
                         class="service-detail-image">
                </div>

                <div class="service-detail-main">
                    <h1 class="page-title">
                        <?php echo htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8'); ?>
                    </h1>

                    <?php if (!is_null($service['price'])): ?>
                        <div class="service-detail-price">
                            Стоимость:
                            <?php echo number_format((float)$service['price'], 2, '.', ' '); ?> ₽
                        </div>
                    <?php endif; ?>

                    <!-- Краткое описание -->
                    <?php if (!empty($service['short_description'])): ?>
                        <section class="service-detail-section">
                            <h2 class="section-title">Краткое описание</h2>
                            <p class="service-short">
                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $service['short_description'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                );
                                ?>
                            </p>
                        </section>
                    <?php endif; ?>

                    <!-- Подробное описание -->
                    <section class="service-detail-section">
                        <h2 class="section-title">Подробное описание услуги</h2>
                        <div class="service-description">
                            <?php
                            echo nl2br(
                                htmlspecialchars(
                                    $service['description'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            );
                            ?>
                        </div>
                    </section>

                    <!-- Характеристики -->
                    <section class="service-detail-section">
                        <h2 class="section-title">Характеристики услуги</h2>
                        <?php if (mysqli_num_rows($propsResult) === 0): ?>
                            <p class="service-description">
                                Характеристики для данной услуги не указаны.
                            </p>
                        <?php else: ?>
                            <ul class="props-list">
                                <?php while ($prop = mysqli_fetch_assoc($propsResult)): ?>
                                    <li>
                                        <strong>
                                            <?php echo htmlspecialchars($prop['property_name'], ENT_QUOTES, 'UTF-8'); ?>:
                                        </strong>
                                        <?php echo htmlspecialchars($prop['property_value'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if ((float)$prop['property_price'] != 0.0): ?>
                                            — +<?php
                                            echo number_format(
                                                (float)$prop['property_price'],
                                                2,
                                                '.',
                                                ' '
                                            ); ?> ₽
                                        <?php endif; ?>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </section>

                    <div class="action-buttons" style="margin-top: 20px;">
                        <a href="appointment.php" class="btn-primary">Записаться на консультацию</a>
                        <a href="catalog.php" class="btn-secondary">&larr; Назад к каталогу</a>
                    </div>
                </div>
            </div>
        </main>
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

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Активная страница в меню и сайдбаре
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';

        document.querySelectorAll('.nav-item').forEach(item => {
            if (item.getAttribute('href') === currentPage) {
                item.classList.add('active');
            }
        });

        document.querySelectorAll('.sidebar-item').forEach(item => {
            if (item.getAttribute('href') === currentPage) {
                item.classList.add('active');
            }
        });
    });
    </script>

<script src="cart.js"></script>
</body>
</html>
