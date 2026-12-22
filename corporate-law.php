<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корпоративное право - Гестион</title>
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
            <div class="specialization-header">
                <div>
                    <h2 class="content-title">Корпоративное право</h2>
                    <p class="content-text">
                        Комплексное юридическое сопровождение бизнеса от регистрации до ликвидации.
                        Мы помогаем компаниям эффективно работать в рамках законодательства и защищаем
                        их интересы в корпоративных спорах.
                    </p>
                    <div class="action-buttons">
                        <a href="appointment.php" class="btn-primary">Консультация для бизнеса</a>
                        <a href="catalog.php" class="btn-secondary">Все услуги</a>
                    </div>
                </div>
                <img src="assets/illustrations/company.webp"
                     alt="Корпоративное право" class="specialization-image">
            </div>

            <hr style="margin: 20px 0; border: none; border-top: 2px solid #e0e0e0;">

            <h3 class="content-title">Корпоративные услуги</h3>

            <div class="catalog-grid" id="services-container">
                <!-- Услуги будут загружены через JavaScript -->
                <div class="loading">Загрузка услуг...</div>
            </div>

            <div class="content-text">
                <p><span class="highlight">Комплексный подход:</span> Мы предоставляем полный спектр
                юридических услуг для бизнеса, от ежедневного сопровождения до сложных корпоративных
                трансформаций.</p>

                <p><span class="highlight">Отраслевая экспертиза:</span> Наша команда имеет успешный опыт
                работы в различных отраслях: IT, строительство, ритейл, производство, финансы.</p>

                <p><span class="highlight">Международный опыт:</span> Помогаем российским компаниям
                выходить на международные рынки и иностранным инвесторам работать в России.</p>
            </div>

            <div class="action-buttons">
                <a href="contacts.php" class="btn-primary">Бесплатная консультация</a>
                <a href="catalog.php" class="btn-secondary">Весь каталог услуг</a>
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
        // Загрузка услуг для корпоративного права
        document.addEventListener('DOMContentLoaded', function() {
            loadServicesByCategory('Корпоративные услуги');
        });

        async function loadServicesByCategory(category) {
            try {
                const response = await fetch('services.json');
                const data = await response.json();
                const services = data.services.filter(service => service.category === category);
                renderServices(services);
            } catch (error) {
                console.error('Ошибка загрузки услуг:', error);
                const container = document.getElementById('services-container');
                if (container) {
                    container.innerHTML =
                        '<div class="error">Ошибка загрузки услуг. Пожалуйста, попробуйте позже.</div>';
                }
            }
        }

        function renderServices(services) {
            const container = document.getElementById('services-container');
            if (!container) return;

            if (services.length === 0) {
                container.innerHTML = '<p>Услуги не найдены</p>';
                return;
            }

            let html = '';
            services.forEach(service => {
                const popularBadge = service.popular ? '<span class="popular-badge">Популярная</span>' : '';

                html += `
                    <div class="service-item">
                        ${popularBadge}
                        <img src="${service.image}"
                             alt="${service.title}" class="service-image">
                        <div class="service-content">
                            <h3 class="service-name">${service.title}</h3>
                            <p class="service-price">${service.price}</p>
                            <p>${service.description}</p>
                            <a href="service-detail.php?id=${service.id}" class="service-link">Подробнее</a>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                }
            });
            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => {
                if (item.getAttribute('href') === currentPage) {
                    item.classList.add('active');
                }
            });
        });
    </script>

    <!-- Скрипт логина в хедере -->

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
</body>
</html>
