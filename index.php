<?php
mb_internal_encoding('UTF-8');
session_start();
require_once 'db.php';

// ----------------- SLIDER PRODUCTS FROM DB -----------------
$sliderProducts = [];
$sql = "
    SELECT id, name, short_description, price, alias
    FROM product
    WHERE ((image IS NOT NULL AND image <> '') OR image_blob IS NOT NULL)
      AND available = 1
    ORDER BY id DESC
    LIMIT 5
";
$res = mysqli_query($conn, $sql);
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $sliderProducts[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гестион - Юридическая компания</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php include 'header.php'; ?>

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

    <!-- Main Content -->
    <main class="content">

        <?php if (!empty($sliderProducts)): ?>
            <section class="hero-slider">
                <div class="hero-slider-track" id="hero_slider_track">
                    <?php foreach ($sliderProducts as $index => $p): ?>
                        <?php
                        $id    = (int)$p['id'];
                        $name  = htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8');
                        $desc  = htmlspecialchars($p['short_description'] ?? '', ENT_QUOTES, 'UTF-8');
                        $price = $p['price'] !== null
                            ? number_format($p['price'], 0, '.', ' ')
                            : null;

                        $imgSrc = demo_image_for_product($p['alias']);
                        ?>
                        <article class="hero-slide<?php echo $index === 0 ? ' hero-slide--active' : ''; ?>">
                            <a href="service-detail.php?id=<?php echo $id; ?>" class="hero-slide-link">
                                <div class="hero-slide-image-wrap">
                                    <img src="<?php echo $imgSrc; ?>"
                                         alt="<?php echo $name; ?>"
                                         class="hero-slide-image">
                                </div>
                                <div class="hero-slide-overlay">
                                    <div class="hero-slide-content">
                                        <h2 class="hero-slide-title"><?php echo $name; ?></h2>
                                        <?php if ($price !== null): ?>
                                            <div class="hero-slide-price">
                                                от <?php echo $price; ?> ₽
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($desc)): ?>
                                            <p class="hero-slide-desc">
                                                <?php
                                                echo mb_strlen($desc) > 140
                                                    ? mb_substr($desc, 0, 140) . '…'
                                                    : $desc;
                                                ?>
                                            </p>
                                        <?php endif; ?>
                                        <span class="hero-slide-cta">Подробнее об услуге →</span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>

                <!-- Arrows -->
                <button class="hero-nav hero-nav--prev" id="hero_prev" aria-label="Предыдущий слайд">
                    &#10094;
                </button>
                <button class="hero-nav hero-nav--next" id="hero_next" aria-label="Следующий слайд">
                    &#10095;
                </button>

                <!-- Dots -->
                <div class="hero-dots" id="hero_dots">
                    <?php foreach ($sliderProducts as $index => $_): ?>
                        <button class="hero-dot<?php echo $index === 0 ? ' hero-dot--active' : ''; ?>"
                                data-index="<?php echo $index; ?>"
                                aria-label="Переключить на слайд <?php echo $index + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <div class="content-header">
            <div class="content-text-container">
                <h2 class="content-title">Каталог юридических услуг</h2>
                <p class="content-text">В каталоге собраны услуги для частных лиц и компаний. Выберите тему, чтобы посмотреть состав работ, сроки и примерную стоимость.</p>
                <p class="content-text"><a href="catalog.php">Все услуги</a> · <a href="practice-areas.php">Области практики</a></p>
            </div>

            <div class="content-image">
                <img src="assets/illustrations/legal-library.webp"
                     alt="Весы и книги в юридической библиотеке">
            </div>
        </div>

        <!-- Lists Section -->
        <div class="lists-section">
            <div class="list-column">
                <h3>Области специализации</h3>
                <ul type="square">
                    <li>Гражданское и коммерческое право</li>
                    <li>Трудовое право и социальное обеспечение</li>
                    <li>Интеллектуальная собственность</li>
                    <li>Недвижимость</li>
                    <li>Уголовное право</li>
                    <li>Коммерческий арбитраж</li>
                </ul>
            </div>
            <div class="list-column">
                <h3>Дополнительные услуги</h3>
                <ol type="A">
                    <li>Составление договоров и соглашений</li>
                    <li>Юридические консультации</li>
                    <li>Нострификация и легализация</li>
                </ol>
            </div>
            <div class="list-column">
                <h3>Основные направления</h3>
                <ul>
                    <li>Юридические консультации
                        <ul style="list-style-type: circle;">
                            <li>Устные консультации</li>
                            <li>Письменные заключения</li>
                        </ul>
                    </li>
                    <li>Судебное представительство</li>
                    <li>Составление договоров</li>
                </ul>
            </div>
        </div>
    </main>

    <!-- Right Sidebar -->
    <aside class="right-sidebar">
        <a href="http://pravo.gov.ru/" class="external-link" target="_blank">
            <i class="fas fa-gavel external-link-icon law-icon"></i>
            <span>Официальный интернет-портал<br>правовой информации</span>
        </a>
        <a href="http://council.gov.ru/" class="external-link" target="_blank">
            <i class="fas fa-landmark external-link-icon court-icon"></i>
            <span>Совет Федерации</span>
        </a>
        <a href="https://base.garant.ru/" class="external-link" target="_blank">
            <i class="fas fa-file-contract external-link-icon contract-icon"></i>
            <span>ГАРАНТ</span>
        </a>
    </aside>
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

<!-- Active nav/sidebar -->
<script>
document.addEventListener('DOMContentLoaded', function() {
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

<!-- HERO SLIDER JS -->
<script>
(function() {
    const track = document.getElementById('hero_slider_track');
    if (!track) return;

    const slides = Array.from(track.querySelectorAll('.hero-slide'));
    const dotsContainer = document.getElementById('hero_dots');
    const dots = dotsContainer ? Array.from(dotsContainer.querySelectorAll('.hero-dot')) : [];

    const prevBtn = document.getElementById('hero_prev');
    const nextBtn = document.getElementById('hero_next');

    const SLIDE_INTERVAL = 5000;
    let current = 0;
    let timerId = null;

    function setActive(index) {
        if (!slides.length) return;

        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;

        slides.forEach((slide, i) => {
            slide.classList.toggle('hero-slide--active', i === index);
        });

        if (dots.length) {
            dots.forEach((dot, i) => {
                dot.classList.toggle('hero-dot--active', i === index);
            });
        }

        current = index;
    }

    function nextSlide() {
        setActive(current + 1);
    }

    function prevSlide() {
        setActive(current - 1);
    }

    function resetTimer() {
        if (timerId) clearInterval(timerId);
        timerId = setInterval(nextSlide, SLIDE_INTERVAL);
    }

    setActive(0);
    resetTimer();

    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            nextSlide();
            resetTimer();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
            e.preventDefault();
            prevSlide();
            resetTimer();
        });
    }

    if (dots.length) {
        dots.forEach(dot => {
            dot.addEventListener('click', function(e) {
                e.preventDefault();
                const idx = parseInt(dot.dataset.index, 10) || 0;
                setActive(idx);
                resetTimer();
            });
        });
    }
})();
</script>

<!-- auth + cart -->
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
