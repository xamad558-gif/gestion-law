<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Области практики - Гестион</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header -->
    <?php include 'header.php'; ?>
    <!-- Main Content -->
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
            <h2 class="content-title">Области практики</h2>

            <p class="content-text">
                Выберите направление, чтобы узнать, какие вопросы к нему относятся.
            </p>

            <!-- Области практики -->
            <div class="practice-areas-grid">
                <!-- Гражданское право -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/civil.webp" alt="" loading="lazy">
                    <h3 class="area-title">Гражданское право</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Договорные споры</li>
                        <li><i class="fas fa-check service-icon"></i> Защита прав потребителей</li>
                        <li><i class="fas fa-check service-icon"></i> Возмещение убытков</li>
                        <li><i class="fas fa-check service-icon"></i> Недвижимость</li>
                        <li><i class="fas fa-check service-icon"></i> Наследственные дела</li>
                    </ul>
                    <div class="area-action">
                        <a href="civil-law.php" class="btn-primary">Подробнее</a>
                    </div>
                </div>

                <!-- Корпоративное право -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/company.webp" alt="" loading="lazy">
                    <h3 class="area-title">Корпоративное право</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Регистрация бизнеса</li>
                        <li><i class="fas fa-check service-icon"></i> Сделки M&A</li>
                        <li><i class="fas fa-check service-icon"></i> Корпоративные споры</li>
                        <li><i class="fas fa-check service-icon"></i> Налоговое консультирование</li>
                        <li><i class="fas fa-check service-icon"></i> Банкротство предприятий</li>
                    </ul>
                    <div class="area-action">
                        <a href="corporate-law.php" class="btn-primary">Подробнее</a>
                    </div>
                </div>

                <!-- Уголовное право -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/criminal.webp" alt="" loading="lazy">
                    <h3 class="area-title">Уголовное право</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Защита на следствии</li>
                        <li><i class="fas fa-check service-icon"></i> Судебная защита</li>
                        <li><i class="fas fa-check service-icon"></i> Экономические преступления</li>
                        <li><i class="fas fa-check service-icon"></i> ДТП и транспортные дела</li>
                        <li><i class="fas fa-check service-icon"></i> Обжалование приговоров</li>
                    </ul>
                    <div class="area-action">
                        <a href="criminal-law.php" class="btn-primary">Подробнее</a>
                    </div>
                </div>

                <!-- Семейное право -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/familylaw.webp" alt="" loading="lazy">
                    <h3 class="area-title">Семейное право</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Расторжение брака</li>
                        <li><i class="fas fa-check service-icon"></i> Споры о детях</li>
                        <li><i class="fas fa-check service-icon"></i> Раздел имущества</li>
                        <li><i class="fas fa-check service-icon"></i> Брачные договоры</li>
                        <li><i class="fas fa-check service-icon"></i> Алиментные обязательства</li>
                    </ul>
                    <div class="area-action">
                        <a href="family-law.php" class="btn-primary">Подробнее</a>
                    </div>
                </div>

                <!-- Наследственное право -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/inheritance.webp" alt="" loading="lazy">
                    <h3 class="area-title">Наследственное право</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Оформление наследства</li>
                        <li><i class="fas fa-check service-icon"></i> Наследственные споры</li>
                        <li><i class="fas fa-check service-icon"></i> Восстановление сроков</li>
                        <li><i class="fas fa-check service-icon"></i> Оспаривание завещаний</li>
                        <li><i class="fas fa-check service-icon"></i> Международное наследство</li>
                    </ul>
                    <div class="area-action">
                        <a href="inheritance-law.php" class="btn-primary">Подробнее</a>
                    </div>
                </div>

                <!-- Интеллектуальная собственность -->
                <div class="practice-area-card">
                    <img class="area-image" src="assets/illustrations/intellectual.webp" alt="" loading="lazy">
                    <h3 class="area-title">Интеллектуальная собственность</h3>
                    <ul class="area-services">
                        <li><i class="fas fa-check service-icon"></i> Регистрация товарных знаков</li>
                        <li><i class="fas fa-check service-icon"></i> Защита авторских прав</li>
                        <li><i class="fas fa-check service-icon"></i> Патентование изобретений</li>
                        <li><i class="fas fa-check service-icon"></i> Лицензионные договоры</li>
                        <li><i class="fas fa-check service-icon"></i> Борьба с контрафактом</li>
                    </ul>
                    <div class="area-action">
                        <a href="service-detail.php?id=intellectual" class="btn-primary">Подробнее</a>
                    </div>
                </div>
            </div>

            <div class="content-text">
                <p><span class="highlight">Комплексный подход:</span> Мы предоставляем полный спектр
                юридических услуг - от консультации до представительства в судах всех инстанций.</p>

                <p><span class="highlight">Межотраслевая экспертиза:</span> Наши юристы имеют опыт
                работы в смежных отраслях права, что позволяет находить нестандартные решения сложных задач.</p>

                <p><span class="highlight">Индивидуальная стратегия:</span> Для каждого клиента
                разрабатывается персональная стратегия защиты интересов с учетом особенностей дела.</p>
            </div>

            <div class="action-buttons">
                <a href="team.php" class="btn-primary">Наши юристы</a>
                <a href="contacts.php" class="btn-primary">Бесплатная консультация</a>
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
        // active в меню и сайдбаре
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
